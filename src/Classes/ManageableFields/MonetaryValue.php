<?php

namespace WebRegulate\LaravelAdministration\Classes\ManageableFields;

use Illuminate\Http\Request;
use Illuminate\View\ComponentAttributeBag;
use WebRegulate\LaravelAdministration\Classes\ManageableModel;
use WebRegulate\LaravelAdministration\Classes\WRLAHelper;
use WebRegulate\LaravelAdministration\Traits\ManageableField;

class MonetaryValue
{
    use ManageableField;

    /**
     * Make method (can be used in any class that extends FormComponent).
     *
     * @param  ?mixed  $column
     * @param  int  $decimalPlaces
     */
    public static function make(?ManageableModel $manageableModel = null, ?string $column = null, string $currencySymbol = '£', int $currencyDecimalMultiplier = 100, $decimalPlaces = 2): static
    {
        $monetaryValueInstance = new static($column, $manageableModel?->model()->{$column}, $manageableModel);
        $monetaryValueInstance->setOptions([
            'currencySymbol' => $currencySymbol,
            'currencyDecimalMultiplier' => $currencyDecimalMultiplier,
            'decimalPlaces' => $decimalPlaces,
        ]);

        // Add default validation rules
        $monetaryValueInstance->validation('numeric|min:0|decimal:0,'.$decimalPlaces);

        return $monetaryValueInstance;
    }

    /**
     * Convert the stored integer value (in the currency's smallest unit, e.g. pence) into the
     * decimal amount shown in and edited by the input.
     */
    protected function toDisplayValue(mixed $storedValue): string
    {
        return number_format((float) $storedValue / $this->options['currencyDecimalMultiplier'], $this->options['decimalPlaces'], '.', '');
    }

    /**
     * The value seeded into livewire / bound to the input. Must match render()'s input value.
     */
    public function getLivewireValue(): mixed
    {
        return $this->toDisplayValue($this->getValue());
    }

    /**
     * Convert the submitted decimal amount to minor units, rounding away floating-point imprecision.
     */
    public function applySubmittedValue(Request $request, mixed $value): mixed
    {
        $value = $request->input($this->getAttribute('name')) * $this->options['currencyDecimalMultiplier'];

        return (int) round($value);
    }

    /**
     * Render the input field.
     */
    public function render(): mixed
    {
        $value = $this->toDisplayValue(old($this->getAttribute('name'), $this->getValue()));

        return view(WRLAHelper::getViewPath('components.forms.input-monetary-value'), [
            'label' => $this->getLabel(),
            'options' => $this->options,
            'attributes' => new ComponentAttributeBag(array_merge($this->htmlAttributes, [
                'name' => $this->getAttribute('name'),
                'value' => $value,
                'type' => 'number',
            ])),

        ])->render();
    }
}
