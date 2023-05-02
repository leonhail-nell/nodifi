import { Tree } from '@positivegroup/nodifi-component-library/dist/components/organisms/types';
import { route } from 'momentum-trail';

export default function useNavigationConfig(): Tree {
  return [
    {
      label: '',
      nodes: [
        {
          key: '0',
          label: 'Home',
          icon: 'home',
          data: route('inertia.home'),
          children: [],
        },
        {
          key: '1',
          label: 'Contacts',
          icon: 'contact',
          data: route('inertia.contacts'),
          children: [],
        },
      ],
    },
    {
      label: 'Finance',
      nodes: [
        {
          key: '1-0',
          label: 'New',
          icon: 'navigation_new',
          children: [
            {
              key: '1-0-0',
              label: 'Quote',
              icon: 'quote',
              children: [],
            },
            {
              key: '1-0-1',
              label: 'Application',
              icon: 'application',
              children: [],
            },
            {
              key: '1-0-2',
              label: 'Tick n Flick',
              icon: 'tick_n_flick',
              children: [],
            },
            {
              key: '1-0-3',
              label: 'Scenario',
              icon: 'scenario',
              children: [],
            },
          ],
        },
        {
          key: '1-1',
          label: 'My Applications',
          icon: 'navigation_myapps',
          children: [
            {
              key: '1-1-0',
              label: 'Scenarios',
              icon: 'scenario',
              children: [],
            },
            {
              key: '1-2-1',
              label: 'Quotes',
              icon: 'quote',
              children: [],
            },
            {
              key: '1-3-2',
              label: 'Drafts',
              icon: 'draft',
              children: [],
            },
            {
              key: '1-4-3',
              label: 'Submitted',
              icon: 'send',
              children: [],
            },
            {
              key: '1-5-1',
              label: 'Settled',
              icon: 'settled',
              children: [],
            },
            {
              key: '1-6-2',
              label: 'Lost',
              icon: 'not_selected',
              children: [],
            },
            {
              key: '1-7-3',
              label: 'Archived',
              icon: 'archived',
              children: [],
            },
          ],
        },
      ],
    },
    {
      label: 'Tools',
      nodes: [
        {
          key: '2-0',
          label: 'Glasses Guide',
          icon: 'glass_guide',
          data: route('inertia.glasses-guide'),
          children: [],
        },
        {
          key: '2-1',
          label: 'ABN Lookup',
          icon: 'abn_lookup',
          children: [],
        },
        {
          key: '2-2',
          label: 'Nodifi Knowledge',
          icon: 'nodifi_knowledge',
          children: [],
        },
        {
          key: '2-3',
          label: 'Servicing Calculator',
          icon: 'application',
          children: [],
        },
      ],
    },
  ];
}
