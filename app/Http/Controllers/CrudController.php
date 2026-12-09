<?php
namespace App\Http\Controllers;
use App\Models\ActivityLog;
use App\Support\Resources;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Super Admin add / edit / delete for every resource defined in App\Support\Resources. */
class CrudController extends Controller
{
    private function cfg(string $res): array { return Resources::get($res) ?? abort(404); }
    private function log(string $a, string $res, $id) { ActivityLog::create(['user_id' => auth()->id(), 'action' => $a, 'target' => "$res #$id"]); }

    public function index(string $res)
    {
        $c = $this->cfg($res);
        return view('portal.crud-index', ['c' => $c, 'res' => $res, 'rows' => $c['model']::with($c['with'] ?? [])->latest('id')->paginate(20)]);
    }

    public function create(string $res)
    {
        $c = $this->cfg($res); abort_if(!empty($c['no_create']), 404);
        return view('portal.crud-form', ['c' => $c, 'res' => $res, 'item' => null]);
    }

    public function edit(string $res, int $id)
    {
        $c = $this->cfg($res);
        return view('portal.crud-form', ['c' => $c, 'res' => $res, 'item' => $c['model']::findOrFail($id)]);
    }

    public function store(Request $r, string $res)
    {
        $c = $this->cfg($res); abort_if(!empty($c['no_create']), 404);
        $item = $c['model']::create($this->clean($r, $c, null));
        $this->afterSave($c, $item, true); $this->log('Created', $res, $item->id);
        return redirect()->route('admin.crud.index', $res)->with('ok', $c['title'] . ' record created.');
    }

    public function update(Request $r, string $res, int $id)
    {
        $c = $this->cfg($res); $item = $c['model']::findOrFail($id);
        $item->update($this->clean($r, $c, $item));
        $this->afterSave($c, $item->fresh(), false); $this->log('Updated', $res, $id);
        return redirect()->route('admin.crud.index', $res)->with('ok', 'Changes saved.');
    }

    public function destroy(string $res, int $id)
    {
        $c = $this->cfg($res); $item = $c['model']::findOrFail($id);
        if ($res === 'users' && $item->id === auth()->id()) return back()->with('err', 'You cannot delete your own account.');
        try { $item->delete(); $this->log('Deleted', $res, $id); }
        catch (\Illuminate\Database\QueryException $e) { return back()->with('err', 'This record is in use by other records and cannot be deleted.'); }
        return back()->with('ok', 'Record deleted.');
    }

    private function afterSave(array $c, $item, bool $created): void { if (isset($c['after'])) ($c['after'])($item, $created); }

    private function clean(Request $r, array $c, $item): array
    {
        $rules = [];
        foreach ($c['fields'] as $f) {
            if ($f['type'] === 'checkbox') continue;
            $x = [!empty($f['req']) ? 'required' : 'nullable'];
            switch ($f['type']) {
                case 'number': $x[] = 'integer'; break;
                case 'email': $x[] = 'email'; break;
                case 'date': $x[] = 'date'; break;
                case 'url': $x[] = 'url'; $x[] = 'max:500'; break;
                case 'file': $x[] = 'file'; $x[] = 'mimes:pdf'; $x[] = 'max:10240'; break;
                case 'password': $x = [$item ? 'nullable' : 'required', 'min:8']; break;
                case 'select': $x[] = Rule::in(array_keys(($f['options'])instanceof \Closure ? ($f['options'])() : $f['options'])); break;
                case 'textarea': $x[] = 'string'; $x[] = 'max:5000'; break;
                default: $x[] = 'string'; $x[] = 'max:255';
            }
            if (!empty($f['unique'])) $x[] = Rule::unique($f['unique'], $f['name'])->ignore($item?->id);
            $rules[$f['name']] = $x;
        }
        $v = $r->validate($rules); $d = [];
        foreach ($c['fields'] as $f) {
            $n = $f['name'];
            if ($f['type'] === 'checkbox') $d[$n] = $r->boolean($n);
            elseif ($f['type'] === 'password') { if (!empty($v[$n])) $d[$n] = Hash::make($v[$n]); }
            elseif ($f['type'] === 'file') { if ($r->hasFile($n)) $d[$n] = $r->file($n)->store('certificates', 'public'); }
            else $d[$n] = $v[$n] ?? null;
        }
        if (!empty($c['slug']) && empty($d['slug'])) {
            $base = Str::slug($d[$c['slug']] ?? 'item'); $slug = $base;
            while ($c['model']::where('slug', $slug)->where('id', '!=', $item?->id ?? 0)->exists()) $slug = $base . '-' . Str::lower(Str::random(4));
            $d['slug'] = $slug;
        }
        return isset($c['before']) ? ($c['before'])($d, $item) : $d;
    }
}
