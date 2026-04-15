<?php

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Assister;
use App\Models\Application\AssisterSubmission;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use App\Models\Application\Box;
use App\Models\Application\Business;
use App\Models\Application\Calculation;
use App\Models\Application\Commitment;
use App\Models\Application\Event;
use App\Models\Application\EventLog;
use App\Models\Application\Expense;
use App\Models\Application\Field;
use App\Models\Application\FileNote;
use App\Models\Application\FinancialLog;
use App\Models\Application\Group;
use App\Models\Application\GroupOrganisation;
use App\Models\Application\Income;
use App\Models\Application\Kind;
use App\Models\Application\Lead;
use App\Models\Application\Lender;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Application\LenderSubmission;
use App\Models\Application\Liability;
use App\Models\Application\Loan;
use App\Models\Application\Location;
use App\Models\Application\Mapping;
use App\Models\Application\MappingResult;
use App\Models\Application\Occupancy;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Models\Application\Quote;
use App\Models\Application\QuoteSetting;
use App\Models\Application\Reference;
use App\Models\Application\Software;
use App\Models\Application\Sub;
use App\Models\Application\Term;
use App\Models\Application\TermGroup;
use App\Models\Application\Theme;
use App\Models\Application\UserSetting;
use App\Models\Application\Validation;
use App\Models\Application\ValidationRule;
use App\Models\Application\Visa;
use App\Models\Flex\Block;
use App\Models\Flex\Component;
use App\Models\Flex\Flow;
use App\Models\Flex\FlowStatus;
use App\Models\Flex\Layout;
use App\Models\Flex\Listener;
use App\Models\Flex\Method;
use App\Models\Flex\MethodType;
use App\Models\Flex\Setting;
use App\Models\Flex\Space;
use App\Models\Flex\State;
use App\Models\Flex\StateType;
use App\Models\Flex\Step;
use App\Models\Flex\StepStatus;
use App\Models\Flex\Subscription;
use App\Models\Flex\Tag;
use App\Permission;
use App\Role;
use App\User;

return [
    'tenants' => [
        // Application models
        'permissions' => [
            'name' => 'permissions',
            'class' => Permission::class,
            'foreign_key' => 'permission_id',
            'reference_prefix' => '17',
        ],
        'roles' => [
            'name' => 'roles',
            'class' => Role::class,
            'foreign_key' => 'role_id',
            'reference_prefix' => '15',
        ],
        'users' => [
            'name' => 'users',
            'class' => User::class,
            'foreign_key' => 'user_id',
            'reference_prefix' => '16',
        ],

        // Finance application models
        'addresses' => [
            'name' => 'addresses',
            'class' => Address::class,
            'foreign_key' => 'address_id',
            'reference_prefix' => '8',
        ],
        'applications' => [
            'name' => 'applications',
            'class' => Application::class,
            'foreign_key' => 'application_id',
            'reference_prefix' => '1',
        ],
        'approles' => [
            'name' => 'approles',
            'class' => App\Models\Application\Role::class,
            'foreign_key' => 'approle_id',
            'reference_prefix' => null,
        ],
        'assets' => [
            'name' => 'assets',
            'class' => Asset::class,
            'foreign_key' => 'asset_id',
            'reference_prefix' => '10',
        ],
        'assister-submissions' => [
            'name' => 'assister-submissions',
            'class' => AssisterSubmission::class,
            'foreign_key' => 'assister_submission_id',
            'reference_prefix' => '57',
        ],
        'assisters' => [
            'name' => 'assisters',
            'class' => Assister::class,
            'foreign_key' => 'assister_id',
            'reference_prefix' => '56',
        ],
        'bid-lenders' => [
            'name' => 'bid_lenders',
            'class' => BidLender::class,
            'foreign_key' => 'bid_lender_id',
            'reference_prefix' => '39',
        ],
        'bids' => [
            'name' => 'bids',
            'class' => Bid::class,
            'foreign_key' => 'bid_id',
            'reference_prefix' => '38',
        ],
        'boxes' => [
            'name' => 'boxes',
            'class' => Box::class,
            'foreign_key' => 'box_id',
            'reference_prefix' => '14',
        ],
        'businesses' => [
            'name' => 'businesses',
            'class' => Business::class,
            'foreign_key' => 'business_id',
            'reference_prefix' => '5',
        ],
        'calculations' => [
            'name' => 'calculations',
            'class' => Calculation::class,
            'foreign_key' => 'calculation_id',
            'reference_prefix' => '40',
        ],
        'financial-logs' => [
            'name' => 'financial-logs',
            'class' => FinancialLog::class,
            'foreign_key' => 'financial_log_id',
            'reference_prefix' => '61',
        ],
        'commitments' => [
            'name' => 'commitments',
            'class' => Commitment::class,
            'foreign_key' => 'commitment_id',
            'reference_prefix' => '55',
        ],
        'event-logs' => [
            'name' => 'event-logs',
            'class' => EventLog::class,
            'foreign_key' => 'event_log_id',
            'reference_prefix' => '51',
        ],
        'events' => [
            'name' => 'events',
            'class' => Event::class,
            'foreign_key' => 'event_id',
            'reference_prefix' => '50',
        ],
        'expenses' => [
            'name' => 'expenses',
            'class' => Expense::class,
            'foreign_key' => 'expense_id',
            'reference_prefix' => '11',
        ],
        'fields' => [
            'name' => 'fields',
            'class' => Field::class,
            'foreign_key' => 'field_id',
            'reference_prefix' => '18',
        ],
        'file-notes' => [
            'name' => 'file-notes',
            'class' => FileNote::class,
            'foreign_key' => 'message_id',
            'reference_prefix' => '49',
        ],
        'groups' => [
            'name' => 'groups',
            'class' => Group::class,
            'foreign_key' => 'group_id',
            'reference_prefix' => '21',
        ],
        'incomes' => [
            'name' => 'incomes',
            'class' => Income::class,
            'foreign_key' => 'income_id',
            'reference_prefix' => '12',
        ],
        'kinds' => [
            'name' => 'kinds',
            'class' => Kind::class,
            'foreign_key' => 'kind_id',
            'reference_prefix' => '23',
        ],
        'leads' => [
            'name' => 'leads',
            'class' => Lead::class,
            'foreign_key' => 'lead_id',
            'reference_prefix' => '41',
        ],
        'lender-quote-algorithms' => [
            'name' => 'lender_quote_algorithms',
            'class' => LenderQuoteAlgorithm::class,
            'foreign_key' => 'lender_quote_algorithm_id',
            'reference_prefix' => '59',
        ],
        'lender-submissions' => [
            'name' => 'lender-submissions',
            'class' => LenderSubmission::class,
            'foreign_key' => 'lender_submission_id',
            'reference_prefix' => '60',
        ],
        'lenders' => [
            'name' => 'lenders',
            'class' => Lender::class,
            'foreign_key' => 'lender_id',
            'reference_prefix' => '58',
        ],
        'liabilities' => [
            'name' => 'liabilities',
            'class' => Liability::class,
            'foreign_key' => 'liability_id',
            'reference_prefix' => '13',
        ],
        'loans' => [
            'name' => 'loans',
            'class' => Loan::class,
            'foreign_key' => 'loan_id',
            'reference_prefix' => '2',
        ],
        'locations' => [
            'name' => 'locations',
            'class' => Location::class,
            'foreign_key' => 'location_id',
            'reference_prefix' => '22',
        ],
        'mapping-results' => [
            'name' => 'mapping-results',
            'class' => MappingResult::class,
            'foreign_key' => 'mapping_result_id',
            'reference_prefix' => '48',
        ],
        'mappings' => [
            'name' => 'mappings',
            'class' => Mapping::class,
            'foreign_key' => 'mapping_id',
            'reference_prefix' => '46',
        ],
        'occupancies' => [
            'name' => 'occupancies',
            'class' => Occupancy::class,
            'foreign_key' => 'occupancy_id',
            'reference_prefix' => '7',
        ],
        'organisations' => [
            'name' => 'organisations',
            'class' => GroupOrganisation::class,
            'foreign_key' => 'organisation_id',
            'reference_prefix' => '19',
        ],
        'parts' => [
            'name' => 'parts',
            'class' => Part::class,
            'foreign_key' => 'part_id',
            'reference_prefix' => '3',
        ],
        'people' => [
            'name' => 'people',
            'class' => Person::class,
            'foreign_key' => 'people_id',
            'reference_prefix' => '4',
        ],
        'purchases' => [
            'name' => 'purchases',
            'class' => Purchase::class,
            'foreign_key' => 'purchase_id',
            'reference_prefix' => '9',
        ],
        'quote-settings' => [
            'name' => 'quote-settings',
            'class' => QuoteSetting::class,
            'foreign_key' => 'quote_setting_id',
            'reference_prefix' => '44',
        ],
        'quotes' => [
            'name' => 'quotes',
            'class' => Quote::class,
            'foreign_key' => 'quote_id',
            'reference_prefix' => '43',
        ],
        'references' => [
            'name' => 'references',
            'class' => Reference::class,
            'foreign_key' => 'reference_id',
            'reference_prefix' => '6',
        ],
        'softwares' => [
            'name' => 'softwares',
            'class' => Software::class,
            'foreign_key' => 'software_id',
            'reference_prefix' => '45',
        ],
        'subs' => [
            'name' => 'subs',
            'class' => Sub::class,
            'foreign_key' => 'sub_id',
            'reference_prefix' => '37',
        ],
        'term-groups' => [
            'name' => 'term-groups',
            'class' => TermGroup::class,
            'foreign_key' => 'term_group_id',
            'reference_prefix' => '54',
        ],
        'terms' => [
            'name' => 'terms',
            'class' => Term::class,
            'foreign_key' => 'term_id',
            'reference_prefix' => '53',
        ],
        'themes' => [
            'name' => 'themes',
            'class' => Theme::class,
            'foreign_key' => 'active_theme_id',
            'reference_prefix' => '20',
        ],
        'user-settings' => [
            'name' => 'user-settings',
            'class' => UserSetting::class,
            'foreign_key' => 'user_setting_id',
            'reference_prefix' => '42',
        ],
        'validation-rules' => [
            'name' => 'validation_rules',
            'class' => ValidationRule::class,
            'foreign_key' => 'validation_rule_id',
            'reference_prefix' => '25',
        ],
        'validations' => [
            'name' => 'validations',
            'class' => Validation::class,
            'foreign_key' => 'validation_id',
            'reference_prefix' => '24',
        ],
        'visas' => [
            'name' => 'visas',
            'class' => Visa::class,
            'foreign_key' => 'visa_id',
            'reference_prefix' => '26',
        ],

        // Flex models
        'blocks' => [
            'name' => 'blocks',
            'class' => Block::class,
            'foreign_key' => 'block_id',
            'reference_prefix' => '27',
        ],
        'components' => [
            'name' => 'components',
            'class' => Component::class,
            'foreign_key' => 'component_id',
            'reference_prefix' => '28',
        ],
        'flow-statuses' => [
            'name' => 'flow-statuses',
            'class' => FlowStatus::class,
            'foreign_key' => 'flow_status_id',
            'reference_prefix' => '30',
        ],
        'flows' => [
            'name' => 'flows',
            'class' => Flow::class,
            'foreign_key' => 'flow_id',
            'reference_prefix' => '29',
        ],
        'layouts' => [
            'name' => 'layouts',
            'class' => Layout::class,
            'foreign_key' => 'layout_id',
            'reference_prefix' => '31',
        ],
        'listeners' => [
            'name' => 'listeners',
            'class' => Listener::class,
            'foreign_key' => 'listener_id',
            'reference_prefix' => null,
        ],
        'method-types' => [
            'name' => 'method_types',
            'class' => MethodType::class,
            'foreign_key' => 'method_type_id',
            'reference_prefix' => null,
        ],
        'methods' => [
            'name' => 'methods',
            'class' => Method::class,
            'foreign_key' => 'method_id',
            'reference_prefix' => null,
        ],
        'settings' => [
            'name' => 'settings',
            'class' => Setting::class,
            'foreign_key' => 'setting_id',
            'reference_prefix' => '32',
        ],
        'spaces' => [
            'name' => 'spaces',
            'class' => Space::class,
            'foreign_key' => 'space_id',
            'reference_prefix' => '33',
        ],
        'state-types' => [
            'name' => 'state_types',
            'class' => StateType::class,
            'foreign_key' => 'state_type_id',
            'reference_prefix' => null,
        ],
        'states' => [
            'name' => 'states',
            'class' => State::class,
            'foreign_key' => 'state_id',
            'reference_prefix' => null,
        ],
        'step-statuses' => [
            'name' => 'step_statuses',
            'class' => StepStatus::class,
            'foreign_key' => 'step_status_id',
            'reference_prefix' => '35',
        ],
        'steps' => [
            'name' => 'steps',
            'class' => Step::class,
            'foreign_key' => 'step_id',
            'reference_prefix' => '34',
        ],
        'subscriptions' => [
            'name' => 'subscriptions',
            'class' => Subscription::class,
            'foreign_key' => 'subscription_id',
            'reference_prefix' => '36',
        ],
        'tags' => [
            'name' => 'tags',
            'class' => Tag::class,
            'foreign_key' => 'tag_id',
            'reference_prefix' => null,
        ],
    ],
];
