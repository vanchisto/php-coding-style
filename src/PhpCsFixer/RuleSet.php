<?php declare(strict_types=1);

namespace Vanchisto\CodingStyle\PhpCsFixer;

class RuleSet
{
    /**
     * @return array<string, mixed>
     */
    public static function getRules(): array
    {
        return [
            '@PSR12' => true,
            'blank_line_after_opening_tag' => false,
            'declare_strict_types' => true,

            'ordered_imports' => ['imports_order' => ['class', 'function', 'const'], 'sort_algorithm' => 'alpha'],

            'native_function_invocation' => ['scope' => 'namespaced'],
            'global_namespace_import' => ['import_functions' => true],

            'type_declaration_spaces' => true,
            'nullable_type_declaration_for_default_null_value' => true,

            'array_syntax' => ['syntax' => 'short'],
            'no_trailing_comma_in_singleline' => true,
            'Vanchisto/no_trailing_comma_in_multiline' => true,

            'statement_indentation' => ['stick_comment_to_next_continuous_control_statement' => true]
        ];
    }
}
