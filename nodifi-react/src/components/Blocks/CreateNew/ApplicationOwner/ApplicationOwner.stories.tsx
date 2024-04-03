import {
  ApplicationOwner,
  ApplicationOwnerManyGroups,
  ApplicationOwnerManyUsers,
  ApplicationOwnerOneGroup,
  ApplicationOwnerOneUser,
  ApplicationOwnerSchemaType,
  applicationOwnerSchema,
  currentUserData,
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
    groups: ApplicationOwnerManyGroups,
    currentUser: currentUserData,
    users: ApplicationOwnerManyUsers,
  },
};

export const OnlyMeManyGroups: Story = {
  args: {
    groups: ApplicationOwnerManyGroups,
    users: ApplicationOwnerOneUser,
  },
};

export const OnlyMeOneGroup: Story = {
  args: {
    groups: ApplicationOwnerOneGroup,
    users: ApplicationOwnerOneUser,
  },
};

export const ManyUserOneGroup: Story = {
  args: {
    groups: ApplicationOwnerOneGroup,
    users: ApplicationOwnerManyUsers,
  },
};

export const CreditPaperManyUserOneGroup: Story = {
  args: {
    fieldBreakpoints: { xs: 8 },
    otherUserFieldBreakpoints: { xs: 8 },
    currentUser: currentUserData,
    groups: ApplicationOwnerOneGroup,
    users: ApplicationOwnerManyUsers,
  },
};
