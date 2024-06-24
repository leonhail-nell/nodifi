import { CreateApplication, PageContainer } from '@/components';
import { CreateApplicationSchemaSchemaType, createApplicationSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import type { Meta, StoryObj } from '@storybook/react';
import { StoryFn } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { FormProvider, useForm } from 'react-hook-form';
import { AccessibleGroupsData, AccessibleUsersData } from './CreateApplication.fixtures';

const meta = {
  title: 'Components/Blocks/Application/Create Application',
  component: CreateApplication,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<CreateApplicationSchemaSchemaType>({
        resolver: zodResolver(createApplicationSchema),
        defaultValues: {
          applicationOwner: {
            owner: undefined,
            groupId: undefined,
            ownerId: undefined,
          },
          confirmBusiness: undefined,
          loanType: '',
        },
        mode: 'onChange',
      });
      return (
        <PageContainer size={'md'}>
          <FormProvider {...methods}>
            <Story />
          </FormProvider>
        </PageContainer>
      );
    },
  ],
  tags: ['autodocs', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=21045-196210&mode=design&t=gtI3oDR1xnQ8CVlb-0',
    },
  },
} satisfies Meta<typeof CreateApplication>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
  parameters: {
    mocks: [
      http.get('/users/accessible-users', () => {
        return HttpResponse.json(AccessibleUsersData);
      }),
      http.get('/users/accessible-groups', () => {
        return HttpResponse.json(AccessibleGroupsData);
      }),
    ],
  },
};
