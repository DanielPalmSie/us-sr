<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Type as GraphQLType;

class RegistrationDataType extends GraphQLType
{
    protected $attributes = [
        'name' => 'RegistrationData',
        'description' => 'Registration data'
    ];

    /*
    * Uncomment following line to make the type input object.
    * http://graphql.org/learn/schema/#input-types
    */
//     protected $inputObject = true;

    public function fields(): array
    {
        return [
            'success' => [
                'type' => Type::string(),
            ],
            'header' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                     return $root->result->header;
                }
            ],
            'username' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->username;
                }
            ],
            'password' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->password;
                }
            ],
            'email' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->email;
                }
            ],
            'mobile' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->mobile;
                }
            ],
            'register_refer' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->register_refer;
                }
            ],
            'tac' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->tac;
                }
            ],
            'register_btn' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->register_btn;
                }
            ],
            'countries' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->countries;
                },
                'selected_object' => [
                    'type' => GraphQL::type('Response'),
                    'always' => ['label', 'value'],
                    'resolve' => function ($root) {
                        return $root->result->countries->selected;
                    }
                ],

                'data_object' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->countries->data_object;
                    },
                    'common' => [
                        'type' => GraphQL::type('Response'),
                        'resolve' => function ($root) {
                            return $root->result->countries->data_object->common;
                        },
                        'options' => [
                            'type' => Type::listOf(GraphQL::type('Response')),
                            'always' => ['label', 'value'],
                            'resolve' => function ($root) {
                                return $root->result->countries->data_object->common->options;
                            }
                        ],
                    ],
                    'all' => [
                        'type' => GraphQL::type('Response'),
                        'resolve' => function ($root) {
                            return $root->result->countries->data_object->all;
                        },
                        'options' => [
                            'type' => Type::listOf(GraphQL::type('Response')),
                            'always' => ['label', 'value'],
                            'resolve' => function ($root) {
                                return $root->result->countries->data_object->all->options;
                            }
                        ],
                    ],

                ],

            ],
            'banners' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->banners;
                },
                'tac' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->banners->tac;
                    }
                ],
                'image_objects' => [
                    'type' => Type::listOf(GraphQL::type('Response')),
                    'always' => ['image_name'],
                    'resolve' => function ($root) {
                        return $root->result->banners->image_objects[0]->image_name;
                    },
                ]

            ],
            'firstname' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->firstname;
                }
            ],
            'lastname' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->lastname;
                }
            ],
            'address' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->address;
                }
            ],
            'zipcode' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->zipcode;
                }
            ],
            'city' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->city;
                }
            ],
            'languages' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->languages;
                },
                'language_object' => [
                    'type' => Type::listOf(GraphQL::type('Response')),
                    'always' => ['label', 'value'],
                    'resolve' => function ($root) {
                        return  $root->result->languages->language_object;
                    },
                ]
            ],
            'bonuscode' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->bonuscode;
                },
                'click' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->bonuscode->click;
                    }
                ],
                'title' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->bonuscode->title;
                    }
                ],
                'value' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->bonuscode->value;
                    }
                ],
            ],
            'dob' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->dob;
                },
                'label' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->dob->label;
                    }
                ],
                'value' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->dob->value;
                    }
                ],
            ],
            'currency' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->currency;
                },
                'label' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->currency->label;
                    }
                ],
                'show' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->currency->show;
                    }
                ],
                'selected' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->currency->selected;
                    },
                    'label' => [
                        'type' => GraphQL::type('Response'),
                        'resolve' => function ($root) {
                            return $root->result->currency->selected->label;
                        }
                    ],
                    'value' => [
                        'type' => GraphQL::type('Response'),
                        'resolve' => function ($root) {
                            return $root->result->currency->selected->value;
                        }
                    ],
                ],
            ],
            'sex' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->sex;
                },
                'label' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->sex->label;
                    }
                ],
                'value' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->sex->value;
                    }
                ],
                'male' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->sex->male;
                    }
                ],
                'female' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->sex->female;
                    }
                ],
            ],
            'validation_code' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->validation_code;
                },
                'label' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->validation_code->label;
                    }
                ],
                'email' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->validation_code->email;
                    },
                    'label' => [
                        'type' => GraphQL::type('Response'),
                        'resolve' => function ($root) {
                            return $root->result->validation_code->value;
                        }
                    ],
                    'value' => [
                        'type' => GraphQL::type('Response'),
                        'resolve' => function ($root) {
                            return $root->result->validation_code->value;
                        }
                    ],
                ],
                'change_email_mobile' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->validation_code->change_email_mobile;
                    }
                ],
                'mobile' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->validation_code->mobile;
                    },
                    'label' => [
                        'type' => GraphQL::type('Response'),
                        'resolve' => function ($root) {
                            return $root->result->validation_code->mobile->label;
                        }
                    ],
                    'value' => [
                        'type' => GraphQL::type('Response'),
                        'resolve' => function ($root) {
                            return $root->result->validation_code->mobile->value;
                        }
                    ],
                ],
                'email_code' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->validation_code->email_code;
                    },
                    'placeholder' => [
                        'type' => GraphQL::type('Response'),
                        'resolve' => function ($root) {
                            return $root->result->validation_code->email_code->placeholder;
                        }
                    ],
                    'value' => [
                        'type' => GraphQL::type('Response'),
                        'resolve' => function ($root) {
                            return $root->result->validation_code->email_code->value;
                        }
                    ],
                ],
                'resend' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->validation_code->resend;
                    }
                ],
            ],

            'newsletter' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->newsletter;
                },
                'label' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->newsletter->label;
                    }
                ],
                'value' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->newsletter->value;
                    }
                ],
            ],
            'age' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->age;
                },
                'label' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->age->label;
                    }
                ],
                'value' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->age->value;
                    }
                ],
                'required' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->age->required;
                    }
                ],
            ],
            'register' => [
                'type' => GraphQL::type('Response'),
                'resolve' => function ($root) {
                    return $root->result->register;
                },
                'label' => [
                    'type' => GraphQL::type('Response'),
                    'resolve' => function ($root) {
                        return $root->result->age->register;
                    }
                ],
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
