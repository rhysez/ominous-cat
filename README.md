This is the source for my personal site. 

You should use the `symfony` CLI command as a prefix for the majority of tasks when working with this project in development.

### Code quality control
Use the following commands to tighten up code before pushing to the remote repository:
* `symfony composer phpstan`: Runs PHPStan static analysis in order to point out any bugs or general problems with the code.
* `symfony composer pint`: Runs Laravel Pint with the `'symfony'` preset, acts as a code style fixer.

### Tests
Run tests with `make tests`.

The above command uses the project's `Makefile` to run tests instead of directly using the Symfony CLI or calling PHPUnit directly.
The `Makefile` automates the regeneration of the testing database and its migrations, meaning that any new contributors don't need
to go through the hassle of setting up their own testing database before being able to run any tests. It also serves as documentation 
for setting up and migrating the testing database manually if required.

### Dependency Injection
The project follows the *Dependency Injection* pattern to ensure that concrete implementations are decoupled from abstract interfaces.

Where possible, services should be type hinted with their interfaces to allow the Symfony service container to autowire the concrete implementation.

Ensure that services are explicitly wired in `config/services.yaml`, even if wiring can be done implicitly - this is for the benefit of documentation. 

### Styles
The project uses Tailwind CSS for styling. The Symfony package configuration for Tailwind should be built automatically upon starting 
the local dev server (see `.symfony.local.yaml`), however if you have issues with the configuration not building properly you can run the following
to manually re-initialise and build it:
```
symfony console tailwind:init
symfony console tailwind:build
```
The project also makes use of the `symfony/ux-twig-component` Symfony package for UI components. All UI components can be found in `templates/components`.

Icons come from `symfony/ux-icons` but they need to be individually pulled in like so:
```
# imports the 'cat' icon from lucide
symfony console ux:icons:import lucide:cat 
```
