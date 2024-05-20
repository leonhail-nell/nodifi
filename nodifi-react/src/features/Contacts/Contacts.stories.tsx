import { Contacts } from '@/features';
import { UserListDataFactory } from '@/utils/Factories';
import type { StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';

const meta = {
  title: 'Features/Contacts/Contacts',
  component: Contacts,
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/contacts']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get('/users/current-user', () => {
        return HttpResponse.json(UserListDataFactory.createMany(8));
      }),
    ],
  },
  tags: ['features', 'Contacts'],
};

type Story = StoryObj<typeof Contacts>;

export default meta;

export const Default: Story = {
  args: {
    referralHubPhoneNumber: '1300 443 410',
    teams: {
      'Broker Success Managers': [
        {
          team: 'Broker Success Managers',
          image: 'PeterFullwood',
          name: 'Peter Fullwood',
          role: 'Broker Success Manager - WA',
          email: 'peter.fullwood@lmg.broker',
          phone: '0447 981 618',
        },
        {
          team: 'Broker Success Managers',
          image: 'DanielAdams',
          name: 'Daniel Adams',
          role: 'Broker Success Manager - NSW & SA',
          email: 'daniel.adams@lmg.broker',
          phone: '0455 399 741',
        },
        {
          team: 'Broker Success Managers',
          image: 'MichaelMarafiote',
          name: 'Michael Marafiote',
          role: 'Broker Success Manager - VIC & QLD',
          email: 'michael.marafiote@lmg.broker',
          phone: '0418 971 036',
        },
      ],
      'Growth and Aggregation': [
        {
          team: 'Growth and Aggregation',
          image: 'MattThompson',
          name: 'Matt Thompson',
          role: 'Growth and Aggregation Manager - QLD',
          email: 'matt.thompson@lmg.broker',
          phone: '0427 442 635',
        },
        {
          team: 'Growth and Aggregation',
          image: 'ClintHawthorne',
          name: 'Clint Hawthorne',
          role: 'Growth and Aggregation Manager - NSW',
          email: 'clint.hawthorne@lmg.broker',
          phone: '0429 371 260',
        },
        {
          team: 'Growth and Aggregation',
          image: 'DanielScollo',
          name: 'Daniel Scollo',
          role: 'Growth and Aggregation Manager - VIC',
          email: 'daniel.scollo@lmg.broker',
          phone: '0472 872 023',
        },
        {
          team: 'Growth and Aggregation',
          image: 'PeterFullwood',
          name: 'Peter Fullwood',
          role: 'Growth and Aggregation Manager - WA',
          email: 'peter.fullwood@lmg.broker',
          phone: '0447 981 618',
        },
      ],
      'Referral Hub Support': [
        {
          team: 'Referral Hub Support',
          image: 'TomMarshall',
          name: 'Tom Marshall',
          role: 'Head of Credit',
          email: 'tom.marshall@lmg.broker',
          phone: null,
        },
        {
          team: 'Referral Hub Support',
          image: 'DeeMattaboni',
          name: 'Dee Mattaboni',
          role: 'Head of Settlements',
          email: 'dee.mattaboni@lmg.broker',
          phone: null,
        },
      ],
    },
  },
};
