<?php

declare(strict_types=1);

namespace App\Command;

use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Filesystem\Filesystem;

#[AsCommand('app:scaffold:admin', 'Generates the admin controller, form and test of an existing entity')]
final readonly class ScaffoldAdminCommand
{
    public function __construct(#[Autowire('%kernel.project_dir%')] private string $projectDir)
    {
    }

    public function __invoke(SymfonyStyle $io, #[Argument('Short name of the entity')] string $entity): int
    {
        $class = 'App\\Entity\\'.$entity;
        if (!class_exists($class)) {
            $io->error(\sprintf('%s does not exist. Create the entity first.', $class));

            return Command::FAILURE;
        }

        $slug = strtolower($entity);
        $fields = '';
        foreach ((new \ReflectionClass($class))->getProperties() as $property) {
            if ('id' !== $property->getName()) {
                $fields .= "\n            ->add('".$property->getName()."')";
            }
        }

        $files = [
            "src/Controller/Admin/{$entity}Controller.php" => <<<PHP
                <?php

                declare(strict_types=1);

                namespace App\\Controller\\Admin;

                use App\\Entity\\{$entity};
                use App\\Form\\{$entity}Type;
                use Doctrine\\ORM\\EntityManagerInterface;
                use Symfony\\Bundle\\FrameworkBundle\\Controller\\AbstractController;
                use Symfony\\Component\\HttpFoundation\\Request;
                use Symfony\\Component\\HttpFoundation\\Response;
                use Symfony\\Component\\Routing\\Attribute\\Route;
                use Symfony\\Component\\Security\\Http\\Attribute\\IsGranted;

                // scaffold:admin v1
                #[Route('/admin/{$slug}s', name: 'admin_{$slug}_')]
                #[IsGranted('ROLE_ADMIN')]
                final class {$entity}Controller extends AbstractController
                {
                    #[Route('', name: 'index', methods: ['GET'])]
                    public function index(EntityManagerInterface \$entityManager): Response
                    {
                        return \$this->render('admin/list.html.twig', ['items' => \$entityManager->getRepository({$entity}::class)->findAll()]);
                    }

                    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
                    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
                    public function edit(Request \$request, EntityManagerInterface \$entityManager, ?{$entity} \$item = null): Response
                    {
                        \$form = \$this->createForm({$entity}Type::class, \$item ?? new {$entity}())->handleRequest(\$request);
                        if (\$form->isSubmitted() && \$form->isValid()) {
                            \$entityManager->persist(\$form->getData());
                            \$entityManager->flush();

                            return \$this->redirectToRoute('admin_{$slug}_index');
                        }

                        return \$this->render('admin/form.html.twig', ['form' => \$form]);
                    }
                }

                PHP,
            "src/Form/{$entity}Type.php" => <<<PHP
                <?php

                declare(strict_types=1);

                namespace App\\Form;

                use App\\Entity\\{$entity};
                use Symfony\\Component\\Form\\AbstractType;
                use Symfony\\Component\\Form\\FormBuilderInterface;
                use Symfony\\Component\\OptionsResolver\\OptionsResolver;

                final class {$entity}Type extends AbstractType
                {
                    public function buildForm(FormBuilderInterface \$builder, array \$options): void
                    {
                        \$builder{$fields};
                    }

                    public function configureOptions(OptionsResolver \$resolver): void
                    {
                        \$resolver->setDefaults(['data_class' => {$entity}::class]);
                    }
                }

                PHP,
            "tests/Admin/{$entity}ControllerTest.php" => <<<PHP
                <?php

                declare(strict_types=1);

                namespace App\\Tests\\Admin;

                use Symfony\\Bundle\\FrameworkBundle\\Test\\WebTestCase;

                final class {$entity}ControllerTest extends WebTestCase
                {
                    public function testAnonymousIsSentToTheLogin(): void
                    {
                        self::createClient()->request('GET', '/admin/{$slug}s');

                        self::assertResponseRedirects('/login');
                    }
                }

                PHP,
        ];

        $filesystem = new Filesystem();
        foreach ($files as $path => $content) {
            if ($filesystem->exists($this->projectDir.'/'.$path)) {
                $io->warning($path.' exists, left alone.');
                continue;
            }
            $filesystem->dumpFile($this->projectDir.'/'.$path, $content);
            $io->writeln('created '.$path);
        }

        return Command::SUCCESS;
    }
}
