<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ClubRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Everyone may send this form for now. On Day 7 only admins will.
        return true;
    }

    /**
     * Runs before the rules: make the slug from the name. "Chess Club" becomes "chess-club".
     */
    protected function prepareForValidation(): void
    {
        $this->merge(['slug' => Str::slug((string) $this->input('name'))]); // chess club -> chess-club, [name, description, slug]
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'max:255'],
            // No two clubs may have the same slug. On the edit form, ignore the club we are editing.
            'slug' => ['required', Rule::unique('clubs', 'slug')->ignore($this->route('club'))],  
            // unique('club', 'slug) -> Chess club, Chess Club, chess club -> chess-club 
            // ignore($this->route('club') -> when we edit the club, chess club -> chess club, description-> 123, name, descrition, slug = chess-club        
            'description' => ['nullable'],
        ];
    }

    /**
     * The slug has no box on the form, so we explain the problem in words about the name.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'slug.required' => 'The name must contain at least one letter or number.',
            'slug.unique' => 'There is already a club with this name.',
        ];
    }
}