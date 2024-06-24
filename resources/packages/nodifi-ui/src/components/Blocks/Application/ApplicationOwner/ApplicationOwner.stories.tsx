import {
  ApplicationOwner,
  ApplicationOwnerForm,
  ApplicationOwnerManyGroups,
  ApplicationOwnerManyUsers,
  ApplicationOwnerOneGroup,
  ApplicationOwnerOneUser,
} from '@/components';
import { applicationOwnerSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import type { StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import z from 'zod';

const applicationOwnerStorySchema = z.object({
  applicationOwner: applicationOwnerSchema,
});

const meta = {
  title: 'Components/Blocks/Application/Application Owner',
  component: ApplicationOwner,
  tags: ['components', 'autodocs', 'blocks'],
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<ApplicationOwnerForm>({
        resolver: zodResolver(applicationOwnerStorySchema),
        defaultValues: {
          applicationOwner: {
            owner: '',
            groupId: '',
            ownerId: '',
          },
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
      canSelectSelf: true,
      groups: ApplicationOwnerManyGroups,
      users: ApplicationOwnerManyUsers,
      defaultUserId: '',
      defaultUserGroupId: '',
    },
  },
};

export const OnlyMeManyGroups: Story = {
  args: {
    access: {
      isFetched: true,
      showGroups: true,
      showUser: false,
      canSelectSelf: true,
      groups: ApplicationOwnerManyGroups,
      users: ApplicationOwnerOneUser,
      defaultUserId: '',
      defaultUserGroupId: '',
    },
  },
};

export const OnlyMeOneGroup: Story = {
  args: {
    access: {
      isFetched: true,
      showGroups: false,
      showUser: false,
      canSelectSelf: true,
      groups: ApplicationOwnerOneGroup,
      users: ApplicationOwnerOneUser,
      defaultUserId: '',
      defaultUserGroupId: '',
    },
  },
};

export const ManyUserOneGroup: Story = {
  args: {
    access: {
      isFetched: true,
      showGroups: false,
      showUser: true,
      canSelectSelf: true,
      groups: ApplicationOwnerOneGroup,
      users: ApplicationOwnerManyUsers,
      defaultUserId: '',
      defaultUserGroupId: '',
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
      canSelectSelf: true,
      groups: ApplicationOwnerOneGroup,
      users: ApplicationOwnerManyUsers,
      defaultUserId: '',
      defaultUserGroupId: '',
    },
  },
};
