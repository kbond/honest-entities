<?php

namespace App\Tests;

use App\Factory\ConferenceTalkFactory;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Zenstruck\Browser\Test\HasBrowser;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

class ConferenceTalkTest extends KernelTestCase
{
    use Factories, ResetDatabase, HasBrowser;

    #[Test]
    public function can_create_conference_talk()
    {
        ConferenceTalkFactory::assert()->empty();

        $this->browser()
            ->visit('/conference-talk/new')
            ->assertSuccessful()
            ->click('Save')
            ->assertOn('/conference-talk/new')
            ->assertSee('This value should not be blank.')
            ->use(fn() => ConferenceTalkFactory::assert()->empty())
            ->fillField('Title', 'Keeping Doctrine Entities Honest')
            ->click('Save')
            ->assertOn('/conference-talk')
        ;

        ConferenceTalkFactory::assert()
            ->count(1)
            ->exists(['title' => 'Keeping Doctrine Entities Honest', 'abstract' => null])
        ;
    }

    #[Test]
    public function can_update_conference_talk()
    {
        $talk = ConferenceTalkFactory::createOne([
            'title' => 'todo',
            'abstract' => 'todo'
        ]);

        $this->browser()
            ->catchExceptions()
            ->visit("/conference-talk/{$talk->getId()}/edit")
            ->assertSuccessful()
            ->fillField('Title', '')
            ->click('Update')
            ->assertOn("/conference-talk/{$talk->getId()}/edit")
            ->assertSee('This value should not be blank.')
            ->use(function() {
                ConferenceTalkFactory::assert()
                    ->count(1)
                    ->exists(['title' => 'todo', 'abstract' => 'todo'])
                ;
            })
            ->fillField('Title', 'Keeping Doctrine Entities Honest')
            ->fillField('Abstract', "Your Doctrine Entities Might Be Lying to You")
            ->click('Update')
            ->assertOn('/conference-talk')
        ;

        ConferenceTalkFactory::assert()
            ->count(1)
            ->exists([
                'title' => 'Keeping Doctrine Entities Honest',
                'abstract' => "Your Doctrine Entities Might Be Lying to You"
            ])
        ;
    }
}
