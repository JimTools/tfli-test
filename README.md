# TFLI: Tech Test

Create a link shorten application based of the spec provided.

![Example APP](./art/example.png)

## Getting Started

Docker is used to build an image with all the dependencies involved ie
`pdo_sqlite` without having to install them on you're locally machine.

By default, the app runs on port 80. to start the container use the following
command. it will also link the working directory as a volume so changes are
reflected.

```shell
docker compose up -d --build
```

Alternatively you can use the php build in server, but you may not having PHP
dependencies installed. however this is untested.

```shell
php -S localhost:80 -t public
```

you shouldn't need this but the database schema is as follows.

```sqlite
create table links
(
    id         integer not null
        constraint links_pk
            primary key autoincrement,
    url        TEXT    not null,
    slug       TEXT    not null
        constraint slug_unique
            unique,
    expires_at INTEGER,
    created_at INTEGER not null
);
```

## What I'd have done differently

Use PHPUnit to full test all areas of the code.

Use React/Vue etc for the frontend, it would have make building a rich user
interface much easier and giving a better UX for the end user.

Used a micro-framework like Slim or Mezzio for basic routing as well as having
PSR-7 requests and responses which would have been the major help for some of
the less interesting but core needs.

Spend more time on the error handing on both frontend and backend. there are
both the bare minimum and not good enough for production.

Implemented compression for the URL and actually hashing, URLS contain a lot of
repeatable data like the TLD and CNAME. for TLD there is a finite list can can
be represented in a simpler form.

Implement a blacklist of domains, if this was production system this is a
requirement for liability purposes, not allowing redirecting or linking to
illegal activates.

Setup xdebug correctly, it's very useful especially for development and
debugging.

create a factory for the repositories and use the IoC Container to resolve the
dependencies. I'd have liked to create a factory to so there are many different
types of repositories ie. MySQL, PostgreSQL, MSSQL ... etc. and inject that into
an action when it's build.

used something like `VitePress` or `Sphinx` if the app was more complicated or
external teams need the docs.

Nicer and more centralized 404 page.

## Docs

the app is broken down into four major areas `Application`, `Actions`,
`Repositories` and  `Validators`.

### Application

there is only one entrypoint into the app [index.php](./public/index.php) this
is responsible for booting the [Application,php](./app/Application.php) which
handles the routing of requestions to `Actions`

### Actions

Actions are an invokable class which is tided to a single action, render main
page, shorten a link or create a link. they are basically an Controller in the
MVC pattern.

### Repositories

Repositories handle the storing and fetching of the data from the database.
there is only one at the
moment [LinkRepository](./app/Repositories/LinkRepository.php) which is a sqlite
implementation.

### Validators

Validator are primarily used inside of `Actions` to validate the users input
and create an Value Object from that.


