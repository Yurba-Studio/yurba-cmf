<?php

namespace Yurba\Cmf\Tests\Fixtures;

class PostPolicy
{
    public function view($user, Post $post): bool
    {
        return ! str_starts_with($post->title, 'Hidden');
    }

    public function update($user, Post $post): bool
    {
        return $this->view($user, $post);
    }
}
