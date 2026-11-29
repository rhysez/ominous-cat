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


