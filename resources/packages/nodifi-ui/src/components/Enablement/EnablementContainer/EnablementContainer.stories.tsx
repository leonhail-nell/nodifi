import type { StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { EnablementContainer } from './EnablementContainer.component';
import { EnablementIndividualDetailsData } from './EnablementContainer.fixtures';

const meta = {
  component: EnablementContainer,
  title: 'Features/Enablement/Enablement Container',
  parameters: {
    layout: 'fullHeight',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=29937-579869&t=Qlf7hD9augZE8iKp-0',
    },
    mocks: [
      http.get('/applications/**/enablement/individual-details', () => {
        return HttpResponse.json(EnablementIndividualDetailsData);
      }),
    ],
  },
  tags: ['features', 'Enablement'],
};

type Story = StoryObj<typeof EnablementContainer>;

export default meta;

export const Default: Story = {
  args: {
    guid: 'b6b6cf03-1419-4293-b5e1-8182b1bfd1c6',
  },
};
