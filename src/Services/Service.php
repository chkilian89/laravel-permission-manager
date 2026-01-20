<?php

namespace SeuVendor\PermissionManager\Services;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class Service
{
    public $model;

    public function __construct($searchParams = null)
    {
        $baseClassName = substr(class_basename($this), 0, strpos(class_basename($this), 'Service'));
        $modelClass = "\\SeuVendor\\PermissionManager\\Models\\$baseClassName";
        $this->model = new $modelClass;

        if (!is_null($searchParams)) {
            $this->loadModel($searchParams);
        }
    }

    public function store(Request $request)
    {
        $this->model->fill($request->all());

        if (!$this->model->save()) {
            return false;
        }

        return $this->model;
    }

    public function update(Request $request, $id)
    {
        $this->model = $this->model->find($id);
        $this->model->fill($request->all());
        if (!$this->model->save()) {
            return false;
        }
        return $this->model;
    }

    public function destroy($id)
    {
        $model = $this->model->find($id);
        if ($model) {
            return $model->delete();
        }
        return false;
    }

    protected function loadModel($searchParams)
    {
        // Implementar lógica de busca se necessário
    }
}
