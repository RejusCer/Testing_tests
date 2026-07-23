<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

use Objects\Person;

require dirname(__DIR__) . "/Objects/Person.php";

final class PersonTest extends TestCase
{
  public function testGetFullNameIsFirstNameAndSurname() : void{
    $person = new Person();

    $person->setFirstName("John");
    $person->setSurname("Doe");

    $this->assertSame("John Doe", $person->getFullName());
  }

}