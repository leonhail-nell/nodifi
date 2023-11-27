import { withNodifiTheme } from '@/utils/common/withNodifiTheme';
import FilterAltOutlinedIcon from '@mui/icons-material/FilterAltOutlined';
import type { Meta, StoryObj } from '@storybook/react';
import { SearchField } from './';

const meta = {
  title: 'Components/Form/Search Field',
  component: SearchField,
  parameters: {
    layout: 'centered',
  },
  decorators: [withNodifiTheme],
  tags: ['autodocs', 'form'],
} satisfies Meta<typeof SearchField>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
};

export const WithEndAdornment: Story = {
  args: {
    endInputAdornment: <FilterAltOutlinedIcon />,
  },
};
