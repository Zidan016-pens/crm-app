<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use OwenIt\Auditing\Models\Audit;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class AuditController extends Controller
{
    public function restore($auditId, $href)
    {
        $audit = Audit::findOrFail($auditId);
        $model = $audit->auditable;

        if (!$model && $audit->event !== 'deleted') {
            return redirect()->back()->with('error', 'Data model tidak ditemukan.');
        }

        $oldValues = $audit->old_values;

        foreach ($oldValues as $key => $value) {
            if (is_string($value) && $this->isJsonArray($value)) {
                $oldValues[$key] = json_decode($value, true);
            }
        }

        if ($audit->event === 'updated') {
            $model->fill($oldValues);

            if ($this->usesSoftDeletes($model) && array_key_exists('deleted_at', $oldValues)) {
                $model->deleted_at = $oldValues['deleted_at'];
            }

            $model->save();

            return redirect()->route($href . '.index')->with('success', 'Berhasil mengembalikan data yang diupdate.');
        }

        if ($audit->event === 'deleted') {
            $modelClass = $audit->auditable_type;

            $existing = $modelClass::withTrashed()->find($audit->auditable_id);

            if ($existing) {
                $existing->restore();

                $existing->fill($oldValues);

                $existing->save();
            } else {
                $restoredModel = new $modelClass();
                $restoredModel->fill($oldValues);

                $restoredModel->setAttribute($restoredModel->getKeyName(), $audit->auditable_id);

                if ($this->usesSoftDeletes($restoredModel)) {
                    $restoredModel->deleted_at = null;
                }

                $restoredModel->save();
            }

            return redirect()->route($href . '.index')->with('success', 'Berhasil mengembalikan data yang dihapus.');
        }


        return redirect()->back()->with('warning', 'Audit tidak dapat direstore.');
    }

    private function isJsonArray($string)
    {
        json_decode($string);
        return json_last_error() === JSON_ERROR_NONE && is_array(json_decode($string, true));
    }

    private function usesSoftDeletes($model = null)
    {
        if (!$model)
            return false;
        return in_array(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses_recursive(get_class($model)));
    }


    public function index(Request $request)
    {
        $audit = QueryBuilder::for(Audit::class)
            ->with(['user'])
            ->allowedFilters([
                AllowedFilter::callback('search', function ($query, $value) {
                    $query->where(function ($query) use ($value) {
                        $query->where('auditable_type', 'like', "%{$value}%")
                            ->orWhere('event', 'like', "%{$value}%")
                            ->orWhereHas('user', function ($q) use ($value) {
                                $q->where('name', 'like', "%" . $value . "%");
                            });
                    });
                }),
            ])
            ->orderBy(
                $request->get('sort', 'created_at'),
                $request->get('direction', 'desc')
            )
            ->paginate(10)
            ->withQueryString();
        return Inertia::render('audits/index', ['audits' => $audit]);
    }
}
