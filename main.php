<?php

require_once 'lib/orm_red_bean.php';

// ============== Database Setup ==============

function setupDatabase(): void
{
    $dbDir = __DIR__ . '/database_orm';
    if (!is_dir($dbDir)) {
        mkdir($dbDir, 0755, true);
    }

    $dbPath = $dbDir . '/database.sqlite';
    R::setup('sqlite:' . $dbPath);

    if (!R::inspect('people')) {
        R::exec('CREATE TABLE IF NOT EXISTS "people" (
            "id" INTEGER PRIMARY KEY AUTOINCREMENT,
            "name" TEXT,
            "mail" TEXT UNIQUE
        )');
    }
}

// ============== Helper Functions ==============

function prompt(string $message): string
{
    echo $message;
    return trim(fgets(STDIN));
}

// ============== CRUD Operations ==============

function listPeople(): void
{
    echo "\n--- All People ---\n";
    $allPeople = R::findAll('people', 'ORDER BY name COLLATE NOCASE');
    if ($allPeople) {
        foreach ($allPeople as $person) {
            echo "ID: {$person->id} | Name: {$person->name} | Email: {$person->mail}\n";
        }
    } else {
        echo "No people found.\n";
    }
    echo "------------------\n";
}

function addPerson(): void
{
    $name = prompt("Enter name: ");
    $mail = prompt("Enter email: ");

    if ($name === '' || $mail === '') {
        echo "Name and email are required.\n";
        return;
    }

    $existing = R::findOne('people', 'mail = ?', [$mail]);
    if ($existing) {
        echo "A person with this email already exists.\n";
        return;
    }

    $person = R::dispense('people');
    $person->name = $name;
    $person->mail = $mail;
    R::store($person);
    echo "Added: {$person->name} <{$person->mail}>\n";
}

function editPerson(): void
{
    $id = (int) prompt("Enter person ID: ");
    $person = R::load('people', $id);

    if (!$person->id) {
        echo "Person with ID $id not found.\n";
        return;
    }

    echo "Current name: {$person->name}\n";
    $newName = prompt("New name (or Enter to keep): ");
    if ($newName !== '') {
        $person->name = $newName;
    }

    echo "Current email: {$person->mail}\n";
    $newMail = prompt("New email (or Enter to keep): ");
    if ($newMail !== '') {
        $person->mail = $newMail;
    }

    R::store($person);
    echo "Updated: {$person->name} <{$person->mail}>\n";
}

function deletePerson(): void
{
    $id = (int) prompt("Enter person ID: ");
    $person = R::load('people', $id);

    if (!$person->id) {
        echo "Person with ID $id not found.\n";
        return;
    }

    $name = $person->name;
    R::trash($person);
    echo "Deleted: $name\n";
}

function seedDefaultPeople(): void
{
    $people = [
        ['name' => 'John Doe', 'mail' => 'john.doe@example.com'],
        ['name' => 'Jane Smith', 'mail' => 'jane.smith@example.com'],
    ];

    foreach ($people as $data) {
        $person = R::findOne('people', 'mail = ?', [$data['mail']]);
        if (!$person) {
            $person = R::dispense('people');
            $person->name = $data['name'];
            $person->mail = $data['mail'];
            R::store($person);
            echo "Created new person: {$person->name}\n";
        } else {
            echo "Person already exists: {$person->name}\n";
        }
    }
}

// ============== Main Loop ==============

function mainLoop(): void
{
    while (true) {
        listPeople();

        $action = prompt("\nOptions: (a)dd, (e)dit, (d)elete, (q)uit: ");

        switch ($action) {
            case 'a':
                addPerson();
                break;
            case 'e':
                editPerson();
                break;
            case 'd':
                deletePerson();
                break;
            case 'q':
                echo "Goodbye!\n";
                return;
            default:
                echo "Invalid option. Try again.\n";
        }
    }
}

// ============== Entry Point ==============

echo "Hello, World!\n";
echo "People Manager Application\n\n";

setupDatabase();
seedDefaultPeople();
mainLoop();
