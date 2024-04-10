import {
  ApplicationOwner,
  ApplicationOwnerManyGroups,
  ApplicationOwnerManyUsers,
  ApplicationOwnerOneGroup,
  ApplicationOwnerOneUser,
  ApplicationOwnerSchemaType,
  applicationOwnerSchema,
} from '@/components';
import { zodResolver } from '@hookform/resolvers/zod';
import type { StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';

const meta = {
  title: 'Components/Blocks/Create New/Application Owner',
  component: ApplicationOwner,
  tags: ['components', 'autodocs', 'blocks'],
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<ApplicationOwnerSchemaType>({
        resolver: zodResolver(applicationOwnerSchema),
        defaultValues: {
          owner: undefined,
          groupId: undefined,
          ownerId: undefined,
        },
        mode: 'onChange',
      });
      return (
        <FormProvider {...methods}>
          <Story />
        </FormProvider>
      );
    },
  ],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=21045-163561&mode=design&t=rgKjM9otql0j7YfR-0',
    },
  },
};

type Story = StoryObj<typeof ApplicationOwner>;

export default meta;

export const Default: Story = {
  args: {
    access: {
      isFetched: true,
      showGroups: true,
      showUser: true,
      groups: ApplicationOwnerManyGroups,
      users: ApplicationOwnerManyUsers,
    },
  },
};

export const OnlyMeManyGroups: Story = {
  args: {
    access: {
      isFetched: true,
      showGroups: true,
      showUser: false,
      groups: ApplicationOwnerManyGroups,
      users: ApplicationOwnerOneUser,
    },
  },
};

export const OnlyMeOneGroup: Story = {
  args: {
    access: {
      isFetched: true,
      showGroups: false,
      showUser: false,
      groups: ApplicationOwnerOneGroup,
      users: ApplicationOwnerOneUser,
    },
  },
};

export const ManyUserOneGroup: Story = {
  args: {
    access: {
      isFetched: true,
      showGroups: false,
      showUser: true,
      groups: ApplicationOwnerOneGroup,
      users: ApplicationOwnerManyUsers,
    },
  },
};

export const CreditPaperManyUserOneGroup: Story = {
  args: {
    fieldBreakpoints: { xs: 8 },
    otherUserFieldBreakpoints: { xs: 8 },
    access: {
      isFetched: true,
      showGroups: false,
      showUser: true,
      groups: ApplicationOwnerOneGroup,
      users: ApplicationOwnerManyUsers,
    },
  },
};
