<?php
 
namespace Hexatex\LaravelValidation\Rules;
 
use Closure;
use DB;
use Hexatex\LaravelValidation\Rules\Traits\ChecksId;
use Illuminate\Contracts\Validation\InvokableRule;
use Illuminate\Foundation\Http\FormRequest;

class MorphIdExists implements InvokableRule
{
    public function __construct(
        protected string $implementationManager,
        protected $idKey = 'id',
        protected $typeKey = 'morph_class',
    ) {}

    public function __invoke($attribute, $id, $fail): void
    {
        $fullTypeKey = substr_replace($attribute, $this->typeKey, -strlen($this->idKey));
        $type = request()->input($fullTypeKey);
        $model = ($this->implementationManager)::get($type);

        $doesntExist = DB::table($model->getTable())->where('id', $id)->doesntExist();
        if ($doesntExist) {
            $fail('The :attribute does not exist.');
        }
    }
}
