import { FieldWrapper } from '@/components';
import { DateFormat } from '@/constants';
import { AttachMoney, Search } from '@mui/icons-material';
import { Autocomplete, InputAdornment, Stack, TextField } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import type { Meta, StoryObj } from '@storybook/react';
import { NumericFormat } from 'react-number-format';

const meta = {
  title: 'Components/Form/Text Fields',
  component: TextField,
  decorators: [],
  parameters: {
    layout: 'centered',
  },
  tags: ['forms', 'autodocs'],
} satisfies Meta<typeof TextField>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    size: 'medium',
  },
  argTypes: {
    size: {
      options: ['small', 'medium', 'large'],
      control: { type: 'select' },
    },
  },
  render: (args) => (
    <Stack spacing={2}>
      <FieldWrapper
        fieldId="textfield"
        label="TextField"
        helpText="Help Text"
        renderField={() => (
          <TextField
            size={args.size}
            placeholder="Placeholder"
            InputProps={{
              startAdornment: (
                <InputAdornment position="start">
                  <Search sx={{ width: '24px' }} />
                </InputAdornment>
              ),
              endAdornment: (
                <InputAdornment position="end">
                  <Search sx={{ width: '24px' }} />
                </InputAdornment>
              ),
            }}
          />
        )}
      />
      <FieldWrapper
        fieldId="currency"
        label="Currency"
        helpText="Help Text"
        renderField={() => (
          <NumericFormat
            customInput={TextField}
            placeholder="0.00"
            decimalScale={2}
            allowNegative={false}
            isAllowed={() => true}
            size={args.size}
            InputProps={{
              startAdornment: (
                <InputAdornment position="start">
                  <AttachMoney sx={{ width: '24px' }} />
                </InputAdornment>
              ),
            }}
          />
        )}
      />
      <FieldWrapper
        fieldId="datepicker"
        label="Desktop Date Picker"
        helpText="Help Text"
        renderField={() => (
          <DesktopDatePicker
            format={DateFormat.DAY_MONTH_YEAR}
            sx={{ width: '100%' }}
            slotProps={{ textField: { size: args.size } }}
          />
        )}
      />
      <FieldWrapper
        fieldId="autocomplete"
        label="Autocomplete"
        helpText="Help Text"
        renderField={() => (
          <Autocomplete
            options={[
              { label: 'Option1', value: 'Option1' },
              { label: 'Option2', value: 'Option2' },
              { label: 'Option3', value: 'Option3' },
            ]}
            getOptionLabel={(option) => option.label}
            filterOptions={(x) => x}
            renderInput={(params) => <TextField {...params} size={args.size} />}
          />
        )}
      />
    </Stack>
  ),
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=2618%3A351966&mode=dev',
    },
  },
};
