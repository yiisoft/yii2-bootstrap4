<?php

/**
 * @package yii2-bootstrap4
 * @author Simon Karlen <simi.albi@outlook.com>
 */

namespace yiiunit\extensions\bootstrap4\data;

use yii\base\Model;

class User extends Model
{
    public ?string $firstName = null;
    public ?string $lastName = null;
    public ?string $username = null;
    public ?string $password = null;

    /**
     * {@inheritdoc}
     */
    #[\Override]
    public function rules(): array
    {
        return [
            ['username', 'string', 'min' => 4],
            ['password', 'string', 'min' => 8, 'max' => '20'],
            [['username', 'password'], 'required']
        ];
    }

    /**
     * {@inheritdoc}
     */
    #[\Override]
    public function attributeHints(): array
    {
        return [
            'username' => 'Your username must be at least 4 characters long',
            'password' => 'Your password must be 8-20 characters long, contain letters and numbers, and must not contain spaces, special characters, or emoji.'
        ];
    }
}
