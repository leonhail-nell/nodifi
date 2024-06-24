import { CheckButton, CheckButtonField, FieldWrapper } from '@/components';
import { Meta, StoryFn, StoryObj } from '@storybook/react';
import { useForm } from 'react-hook-form';

const meta = {
  title: 'Components/Form/Check Button Field',
  component: CheckButtonField,
  parameters: {
    design: {
      type: 'figma',
      url: '',
    },
  },
  decorators: [
    (Story: StoryFn) => {
      const { control } = useForm<{ users: string[] }>({
        defaultValues: {
          users: [],
        },
      });

      return (
        <FieldWrapper
          label="Users"
          fieldId="users"
          renderField={() => (
            <Story
              args={{
                id: 'users',
                control: control,
                name: 'users',
                children: (
                  <>
                    <CheckButton title={'Person 2'} subtitle={'Applicant'} value={'2-2'} />
                    <CheckButton title={'Person 2'} subtitle={'Applicant'} value={'2-3'} />
                  </>
                ),
              }}
            />
          )}
        />
      );
    },
  ],
  tags: ['inputs', 'autodocs'],
} satisfies Meta<typeof CheckButtonField>;

type Story = StoryObj<typeof CheckButtonField>;

export default meta;

export const Default: Story = {};
