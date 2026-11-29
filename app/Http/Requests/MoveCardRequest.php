<?php

namespace App\Http\Requests;

use App\Models\Card;
use App\Models\Column;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class MoveCardRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'column_id' => ['required', 'integer', 'exists:columns,id'],
            'position' => ['required', 'integer', 'min:0'],
        ];
    }

    /**
     * Validate that the target column belongs to the card's board.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $card = $this->route('card');
                $column = Column::find($this->integer('column_id'));

                if ($card instanceof Card && $column && $card->column->board_id !== $column->board_id) {
                    $validator->errors()->add('column_id', 'Kolom tidak berada di board yang sama.');
                }
            },
        ];
    }
}
