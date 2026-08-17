# Decisions

## PHP 8.2 EOL

The brief asked me to support
all [Non-EOL versions](https://www.php.net/supported-versions.php) of PHP 8.2 is
while technically still supported is in security fixes only and only has 4
months left of active support. While I will follow the brief I won't do this for
an real project, instead choosing to opt for the latest version if it's an
internal package only. and bumping that to 8.3 if it's an library.

## PSR Standards

While I would like to use implement PSR standards PSR-3 (logger), PSR-7
(HTTP-messages), PSR-15 (middleware) and at a push PSR-11 (container) this would
go against the brief of no external dependencies, except composer and tailwind.
The other reason is that to correctly implement four different standards would
easily blow pass the allowed time budget of three hours maximum.

The only standard I'll be a PSR-12 the updated version of coding style guide, as
that required no external dependencies to implement but does to enforce.

## Editor Config

While I'll only ever be sole person to work on this, it's good practice to set
up [Editor Config](https://editorconfig.org) for cleaner git diffs when working
in collaboration with other people.

Generally inspiration
by [Symfony](https://github.com/symfony/symfony/blob/8.2/.editorconfig)

## Using Docker

Will use docker for portability of code, so other developer/assesors don't have
to install correct versions of php or dependencies to get this to work on their
machine. Using the `php:8.2-apache` image while I prefer nginx and php-fpm for
performance this base image is simpler and less time consuming to setup.

## Base64 ID's

Using YouTube as insperation I'm going to be encloding the slug as of the
shorten link as `ID + 4 random bytes` base64 encoded, this will make the
reulting slug short and unqiue enough to hopefully never colide. like like if I
used crc32.

## UTC Time

UTC will be the time the systems users, frontend will need to convert the time
into UTC from local time. i.e. BST to UTC.
