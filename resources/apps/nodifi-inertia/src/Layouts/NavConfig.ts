import { type NavItemType } from '@/Layouts';
import { features } from '@/Services/features';
import {
  AcademicCapIcon,
  ArchiveBoxIcon,
  BookOpenIcon,
  CalculatorIcon,
  ChatBubbleLeftEllipsisIcon,
  CheckBadgeIcon,
  ClipboardIcon,
  CubeTransparentIcon,
  DocumentTextIcon,
  FolderIcon,
  HomeIcon,
  MagnifyingGlassIcon,
  NewspaperIcon,
  PaperAirplaneIcon,
  PencilIcon,
  PencilSquareIcon,
  PlusCircleIcon,
  PlusIcon,
  RectangleGroupIcon,
  UserCircleIcon,
  UsersIcon,
  XCircleIcon,
} from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3';
import { route } from 'momentum-trail';

function afxNavigation(): NavItemType[] {
  return [
    {
      id: '0',
      href: route('inertia.create-referral'),
      linkElement: Link,
      label: 'New Referral',
      icon: PlusCircleIcon,
    },
    {
      id: '1',
      href: route('inertia.dashboard'),
      linkElement: Link,
      label: 'Dashboard',
      icon: RectangleGroupIcon,
    },
    {
      id: '2',
      href: route('inertia.marketplace'),
      linkElement: Link,
      label: 'Marketplace',
      icon: CubeTransparentIcon,
    },
    {
      id: '3',
      href: route('inertia.settings.user'),
      linkElement: Link,
      label: 'My Account',
      icon: UserCircleIcon,
    },
  ];
}

function navConfig(user: App.Data.UserData): NavItemType[] {
  return [
    {
      id: '0',
      href: route('inertia.home'),
      linkElement: Link,
      label: 'Home',
      children: [],
      icon: HomeIcon,
    },
    {
      id: '1',
      href: '#',
      linkElement: 'a',
      label: 'New',
      children: [
        {
          id: '1-0',
          href: '/quotes/create',
          linkElement: Link,
          label: 'Quote',
          icon: ChatBubbleLeftEllipsisIcon,
          visible: features.selectQuote(user),
        },
        {
          id: '1-1',
          href: route('inertia.applications.create'),
          linkElement: Link,
          label: 'Application',
          icon: PencilSquareIcon,
        },
        {
          id: '1-2',
          href: '/credit-paper/create',
          linkElement: Link,
          label: 'Credit Paper',
          icon: ClipboardIcon,
        },
        {
          id: '1-3',
          href: route('inertia.tickflick.index'),
          linkElement: Link,
          label: 'Tick n Flick',
          icon: CheckBadgeIcon,
          visible: features.selectTickNFlick(user),
        },
        {
          id: '1-4',
          href: route('inertia.scenarios.create'),
          linkElement: Link,
          label: 'Scenario',
          icon: DocumentTextIcon,
          visible: features.selectScenario(user),
        },
      ],
      icon: PlusIcon,
    },
    {
      id: '2',
      href: '#',
      linkElement: 'a',
      label: 'MyApps',
      children: [
        {
          id: '2-0',
          href: route('inertia.scenarios.index'),
          linkElement: Link,
          label: 'Scenarios',
          icon: DocumentTextIcon,
          visible: features.selectScenario(user),
        },
        {
          id: '2-1',
          href: route('inertia.applications.drafts'),
          linkElement: Link,
          label: 'Drafts',
          icon: PencilIcon,
        },
        {
          id: '2-2',
          href: route('inertia.applications.submissions'),
          linkElement: Link,
          label: 'Submissions',
          icon: PaperAirplaneIcon,
        },
        {
          id: '2-3',
          href: route('inertia.applications.settled'),
          linkElement: Link,
          label: 'Settled',
          icon: CheckBadgeIcon,
        },
        {
          id: '2-4',
          href: route('inertia.applications.lost'),
          linkElement: Link,
          label: 'Lost',
          icon: XCircleIcon,
        },
        {
          id: '2-5',
          href: route('inertia.applications.archived'),
          linkElement: Link,
          label: 'Archived',
          icon: ArchiveBoxIcon,
        },
      ],
      icon: FolderIcon,
    },
    {
      id: '3',
      href: '/quotes',
      linkElement: Link,
      label: 'Quotes',
      icon: ChatBubbleLeftEllipsisIcon,
      visible: features.selectQuote(user),
    },
    {
      id: '4',
      href: '/credit-paper',
      linkElement: Link,
      label: 'Credit Papers',
      icon: ClipboardIcon,
      visible: features.selectCreditPapers(user),
    },
    {
      id: '5',
      href: route('inertia.contacts'),
      linkElement: Link,
      label: 'Contacts',
      icon: UsersIcon,
    },
  ];
}

function toolConfig(): NavItemType[] {
  return [
    {
      id: 't-0',
      href: route('inertia.glass-guide'),
      linkElement: Link,
      label: "Glass's Guide",
      icon: NewspaperIcon,
    },
    {
      id: 't-1',
      href: route('inertia.abn-lookup'),
      linkElement: Link,
      label: 'ABN Lookup',
      icon: MagnifyingGlassIcon,
    },
    {
      id: 't-2',
      href: '/broker-hub',
      linkElement: Link,
      label: 'Broker Hub',
      icon: AcademicCapIcon,
    },
    {
      id: 't-3',
      href: route('inertia.servicing-calculator.index'),
      linkElement: Link,
      label: 'Servicing Calculator',
      icon: CalculatorIcon,
    },
    {
      id: 't-4',
      href: route('inertia.ytd-pay-calculator'),
      linkElement: Link,
      label: 'Year to Date Pay Calculator',
      icon: CalculatorIcon,
    },
    {
      id: 't-5',
      href: route('inertia.bas-calculator'),
      linkElement: Link,
      label: 'BAS Profit Calculator',
      icon: CalculatorIcon,
    },
    {
      id: 't-6',
      href: route('inertia.statement-of-position'),
      linkElement: Link,
      label: 'Statement Of Position',
      icon: CalculatorIcon,
    },
    {
      id: 't-7',
      href: route('inertia.property-development-funding-worksheet'),
      linkElement: Link,
      label: 'Property Development Funding Worksheet',
      icon: CalculatorIcon,
    },
    {
      id: 't-8',
      href: route('inertia.weighted-average-lease-expiry'),
      linkElement: Link,
      label: 'Weighted Average Lease Expiry',
      icon: CalculatorIcon,
    },
    {
      id: 't-9',
      href: '/simplekyc',
      linkElement: Link,
      label: 'SimpleKYC',
      icon: BookOpenIcon,
    },
  ];
}

function userDropdownConfig(user: App.Data.UserData) {
  return [
    { id: '0', href: route('inertia.settings.user'), label: 'User Settings' },
    {
      id: '1',
      href: route('inertia.settings.integrations.index'),
      label: 'Integration Settings',
      visible: features.selectIntegrations(user),
    },
    {
      id: '2',
      href: route('inertia.settings.group.index'),
      label: 'Group Settings',
      visible: features.selectGroupSettings(user),
    },
    { id: '3', href: route('logout'), label: 'Logout' },
  ];
}

export { afxNavigation, navConfig, toolConfig, userDropdownConfig };
