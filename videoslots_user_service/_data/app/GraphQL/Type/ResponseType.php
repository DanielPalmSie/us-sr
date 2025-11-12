<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Type as GraphQLType;

class ResponseType extends GraphQLType
{
    protected $attributes = [
        'name' => 'Response',
    ];

    /*
    * Uncomment following line to make the type input object.
    * http://graphql.org/learn/schema/#input-types
    */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'title' => [
                'type' => Type::string(),
            ],
            'title2' => [
                'type' => Type::string(),
            ],
            'info' => [
                'type' => Type::string(),
            ],
            'chat_url' => [
                'type' => Type::string(),
            ],
            'step' => [
                'type' => Type::string(),
            ],
            'message' => [
                'type' => Type::string(),
            ],
            'value' => [
                'type' => Type::string(),
            ],
            'value2' => [
                'type' => Type::string(),
            ],
            'prefix' => [
                'type' => Type::string(),
            ],
            'show' => [
                'type' => Type::string(),
            ],
            'link_title' => [
                'type' => Type::string(),
            ],
            'link' => [
                'type' => Type::string(),
            ],
            'scalar' => [
                'type' => Type::string(),
            ],
            'placeholder' => [
                'type' => Type::string(),
            ],
            'data' => [
                'type' => Type::string(),
            ],
            'selected' => [
                'type' => Type::string(),
            ],
            'header' => [
                'type' => Type::string(),
            ],
            'label' => [
                'type' => Type::string(),
            ],
            'id' => [
                'type' => Type::string(),
            ],
            'tac' => [
                'type' => GraphQL::type('Response'),
            ],
            'male' => [
                'type' => Type::string(),
            ],
            'female' => [
                'type' => Type::string(),
            ],
            'selected_object' => [
                'type' => GraphQL::type('Response'),
            ],
            'data_object' => [
                'type' => GraphQL::type('Response'),
            ],
            'common' => [
                'type' => GraphQL::type('Response'),
            ],
            'type' => [
                'type' => Type::string(),
            ],
            'option' => [
                'type' => Type::string(),
            ],
            'image_name' => [
                'type' => Type::string(),
            ],
            'click' => [
                'type' => Type::string(),
            ],
            'options' => [
                'type' => Type::listOf(GraphQL::type('Response')),
            ],
            'dob' => [
                'type' => Type::listOf(GraphQL::type('Response')),
            ],
            'language_object' => [
                'type' => Type::listOf(GraphQL::type('Response')),
            ],
            'data_banners' => [
                'type' => GraphQL::type('Response')
            ],
            'currency' => [
                'type' => GraphQL::type('Response')
            ],
            'all' => [
                'type' => GraphQL::type('Response'),
            ],
            'image_objects' => [
                'type' => Type::listOf(GraphQL::type('Response')),
            ],
            'languages' => [
                'type' => GraphQL::type('Response'),
            ],


            'email' => [
                'type' => GraphQL::type('Response'),
            ],
            'mobile' => [
                'type' => GraphQL::type('Response'),
            ],
            'email_code' => [
                'type' => GraphQL::type('Response'),
            ],
            'newsletter' => [
                'type' => GraphQL::type('Response'),
            ],
            'register' => [
                'type' => GraphQL::type('Response'),
            ],
            'age' => [
                'type' => GraphQL::type('Response'),
            ],
            'change_email_mobile' => [
                'type' => Type::string(),
            ],
            'required' => [
                'type' => Type::string(),
            ],

            'info_object' => [
                'type' => GraphQL::type('Response'),
            ],

        ];
    }

    // If you want to resolve the field yourself, you can declare a method
    // with the following format resolve[FIELD_NAME]Field()
    /*
    protected function resolveEmailField($root, $args)
    {
        return strtolower($root->email);
    }
    * */
}
