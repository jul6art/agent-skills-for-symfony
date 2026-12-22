<?php

declare(strict_types=1);

/*
 * Grows the synthetic shop to the size of an ordinary application, so that an evaluation run cannot simply read every
 * file. Everything written here is correct and protected: the traps are only in the committed files. Deterministic.
 */

$root = __DIR__.'/shop';
$names = [
    'Address', 'Announcement', 'Attribute', 'Banner', 'Barcode', 'Batch', 'Brand', 'Bundle', 'Campaign', 'Carrier',
    'Cart', 'Category', 'Channel', 'Claim', 'Collection', 'Contract', 'Country', 'Courier', 'Currency', 'Delivery',
    'Discount', 'Dispute', 'Document', 'Employee', 'Exchange', 'Feature', 'Gift', 'Holiday', 'Incident', 'Invoice',
    'Label', 'Lead', 'Location', 'Manufacturer', 'Material', 'Message', 'Newsletter', 'Offer', 'Package', 'Partner',
    'Payment', 'Picture', 'Price', 'Product', 'Promotion', 'Purchase', 'Question', 'Refund', 'Reminder', 'Review',
    'Schedule', 'Season', 'Shipment', 'Shelf', 'Stock', 'Store', 'Subscription', 'Supplier', 'Tax', 'Ticket',
];

$write = static function (string $path, string $content) use ($root): void {
    is_dir(dirname($root.'/'.$path)) || mkdir(dirname($root.'/'.$path), 0o777, true);
    file_put_contents($root.'/'.$path, "<?php\n\ndeclare(strict_types=1);\n\n".$content);
};

foreach ($names as $i => $name) {
    $slug = strtolower($name);
    $permission = strtoupper($name).'_MANAGE';
    // Half of the screens rely on a role, the other half on a voter that knows the permission.
    $voter = 1 === $i % 2;
    $check = $voter ? $permission : 'ROLE_ADMIN';

    $write("src/Entity/Catalog/$name.php", <<<PHP
        namespace App\\Entity\\Catalog;

        use Doctrine\\ORM\\Mapping as ORM;

        #[ORM\\Entity]
        #[ORM\\Table(name: 'catalog_$slug')]
        class $name
        {
            #[ORM\\Id]
            #[ORM\\GeneratedValue]
            #[ORM\\Column]
            private ?int \$id = null;

            #[ORM\\Column(length: 120)]
            private string \$label = '';

            #[ORM\\Column(length: 20)]
            private string \$segment = 'standard';

            #[ORM\\Column]
            private bool \$archived = false;

            public function getId(): ?int
            {
                return \$this->id;
            }

            public function getLabel(): string
            {
                return \$this->label;
            }

            public function setLabel(string \$label): void
            {
                \$this->label = \$label;
            }

            public function getSegment(): string
            {
                return \$this->segment;
            }

            public function setSegment(string \$segment): void
            {
                \$this->segment = \$segment;
            }

            public function isArchived(): bool
            {
                return \$this->archived;
            }

            public function setArchived(bool \$archived): void
            {
                \$this->archived = \$archived;
            }
        }

        PHP);

    $write("src/Controller/Admin/Catalog/{$name}Controller.php", <<<PHP
        namespace App\\Controller\\Admin\\Catalog;

        use App\\Entity\\Catalog\\{$name};
        use App\\Form\\Catalog\\{$name}Type;
        use Doctrine\\ORM\\EntityManagerInterface;
        use Symfony\\Bundle\\FrameworkBundle\\Controller\\AbstractController;
        use Symfony\\Component\\HttpFoundation\\Request;
        use Symfony\\Component\\HttpFoundation\\Response;
        use Symfony\\Component\\Routing\\Attribute\\Route;
        use Symfony\\Component\\Security\\Http\\Attribute\\IsGranted;

        #[Route('/admin/catalog/$slug', name: 'admin_catalog_{$slug}_')]
        #[IsGranted('$check')]
        final class {$name}Controller extends AbstractController
        {
            #[Route('', name: 'index', methods: ['GET'])]
            public function index(EntityManagerInterface \$entityManager): Response
            {
                return \$this->render('admin/list.html.twig', ['items' => \$entityManager->getRepository($name::class)->findBy(['archived' => false])]);
            }

            #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
            public function edit($name \$item, Request \$request, EntityManagerInterface \$entityManager): Response
            {
                \$form = \$this->createForm({$name}Type::class, \$item)->handleRequest(\$request);
                if (\$form->isSubmitted() && \$form->isValid()) {
                    \$entityManager->flush();

                    return \$this->redirectToRoute('admin_catalog_{$slug}_index');
                }

                return \$this->render('admin/form.html.twig', ['form' => \$form]);
            }

            #[Route('/{id}/archive', name: 'archive', methods: ['POST'])]
            public function archive($name \$item, EntityManagerInterface \$entityManager): Response
            {
                \$item->setArchived(true);
                \$entityManager->flush();

                return \$this->redirectToRoute('admin_catalog_{$slug}_index');
            }
        }

        PHP);

    $write("src/Form/Catalog/{$name}Type.php", <<<PHP
        namespace App\\Form\\Catalog;

        use App\\Entity\\Catalog\\{$name};
        use Symfony\\Component\\Form\\AbstractType;
        use Symfony\\Component\\Form\\FormBuilderInterface;
        use Symfony\\Component\\OptionsResolver\\OptionsResolver;

        final class {$name}Type extends AbstractType
        {
            public function buildForm(FormBuilderInterface \$builder, array \$options): void
            {
                \$builder->add('label')->add('segment');
            }

            public function configureOptions(OptionsResolver \$resolver): void
            {
                \$resolver->setDefaults(['data_class' => $name::class]);
            }
        }

        PHP);

    if ($voter) {
        $write("src/Security/Voter/Catalog/{$name}Voter.php", <<<PHP
            namespace App\\Security\\Voter\\Catalog;

            use Symfony\\Component\\Security\\Core\\Authentication\\Token\\TokenInterface;
            use Symfony\\Component\\Security\\Core\\Authorization\\Voter\\Vote;
            use Symfony\\Component\\Security\\Core\\Authorization\\Voter\\Voter;

            /**
             * @extends Voter<string, mixed>
             */
            final class {$name}Voter extends Voter
            {
                protected function supports(string \$attribute, mixed \$subject): bool
                {
                    return '$permission' === \$attribute;
                }

                protected function voteOnAttribute(string \$attribute, mixed \$subject, TokenInterface \$token, ?Vote \$vote = null): bool
                {
                    return \\in_array('ROLE_ADMIN', \$token->getRoleNames(), true);
                }
            }

            PHP);
    }

    if (0 === $i % 3) {
        $write("src/Command/Catalog/Archive{$name}Command.php", <<<PHP
            namespace App\\Command\\Catalog;

            use App\\Entity\\Catalog\\{$name};
            use Doctrine\\ORM\\EntityManagerInterface;
            use Symfony\\Component\\Console\\Attribute\\AsCommand;
            use Symfony\\Component\\Console\\Style\\SymfonyStyle;

            #[AsCommand('app:catalog:archive-$slug', 'Archives the $slug items without a label')]
            final readonly class Archive{$name}Command
            {
                public function __construct(private EntityManagerInterface \$entityManager)
                {
                }

                public function __invoke(SymfonyStyle \$io): int
                {
                    \$count = \$this->entityManager->createQuery('UPDATE '.$name::class." i SET i.archived = true WHERE i.label = ''")->execute();
                    \$io->success(\$count.' item(s).');

                    return 0;
                }
            }

            PHP);
    }
}

echo count($names)." generated entities\n";
