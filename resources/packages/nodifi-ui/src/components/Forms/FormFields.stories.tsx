import {
  ColorInputField,
  CurrencyField,
  DatePickerField,
  FieldWrapper,
  FileInputField,
  IncrementorField,
  MonthYearField,
  PercentageField,
  ToggleButtonField,
  YearField,
} from '@/components';
import { DateFormat } from '@/constants';
import { Autocomplete, Box, Button, MenuItem, Select, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { grey } from '@mui/material/colors';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import type { Meta, StoryObj } from '@storybook/react';
import { useForm } from 'react-hook-form';

const meta = {
  title: 'Components/Form/Form Fields',
  component: TextField,
  decorators: [],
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
  render: (args) => {
    // eslint-disable-next-line react-hooks/rules-of-hooks
    const methods = useForm();

    return (
      <>
        <Stack direction={'column'} spacing={2}>
          <Box border={1} borderColor={grey[300]} boxShadow={3}>
            <Box bgcolor={grey[100]} padding={1}>
              <Typography variant="body2">Text Field</Typography>
            </Box>

            <Box padding={1} maxWidth={300}>
              <FieldWrapper fieldId="id" label="Full Name" renderField={() => <TextField size={args.size} />} />
            </Box>
          </Box>

          <Box border={1} borderColor={grey[300]} boxShadow={3}>
            <Box bgcolor={grey[100]} padding={1}>
              <Typography variant="body2">Autocomplete</Typography>
            </Box>

            <Box padding={1} maxWidth={300}>
              <FieldWrapper
                fieldId="id"
                label="Address"
                renderField={() => (
                  <Autocomplete
                    disablePortal
                    id="combo-box-demo"
                    getOptionLabel={(option) => option.toString()}
                    options={[1, 2, 3]}
                    renderInput={(params) => <TextField {...params} size={args.size} />}
                  />
                )}
              />
            </Box>
          </Box>

          <Box border={1} borderColor={grey[300]} boxShadow={3}>
            <Box bgcolor={grey[100]} padding={1}>
              <Typography variant="body2">Select</Typography>
            </Box>

            <Box padding={1} maxWidth={300}>
              <FieldWrapper
                fieldId="id"
                label="State"
                renderField={() => (
                  <Select aria-placeholder="Select" size={args.size}>
                    <MenuItem value={10}>Ten</MenuItem>
                  </Select>
                )}
              />
            </Box>
          </Box>

          <Box border={1} borderColor={grey[300]} boxShadow={3}>
            <Box bgcolor={grey[100]} padding={1}>
              <Typography variant="body2">Toggle Button Field</Typography>
            </Box>

            <Box padding={1} maxWidth={300}>
              <FieldWrapper
                fieldId="id"
                label="Bankruptcy Claimed"
                renderField={() => (
                  <ToggleButtonField
                    id="additionalPayments"
                    name="initialPreferences.additionalPayments"
                    control={methods.control}
                    size={args.size}
                  >
                    <ToggleButton value={true}>Yes</ToggleButton>
                    <ToggleButton value={false}>No</ToggleButton>
                  </ToggleButtonField>
                )}
              />
            </Box>
          </Box>

          <Box border={1} borderColor={grey[300]} boxShadow={3}>
            <Box bgcolor={grey[100]} padding={1}>
              <Typography variant="body2">Button</Typography>
            </Box>

            <Box padding={1} maxWidth={300}>
              <FieldWrapper
                fieldId="id"
                label="Selectable"
                renderField={() => (
                  <Button size={args.size} variant="outlined">
                    Button
                  </Button>
                )}
              />
            </Box>
          </Box>

          <Box border={1} borderColor={grey[300]} boxShadow={3}>
            <Box bgcolor={grey[100]} padding={1}>
              <Typography variant="body2">Desktop Date Picker</Typography>
            </Box>

            <Box padding={1} maxWidth={300}>
              <FieldWrapper
                fieldId="datepicker"
                label="GST Registration Date"
                renderField={() => (
                  <DesktopDatePicker
                    format={DateFormat.DAY_MONTH_YEAR}
                    slotProps={{ textField: { size: args.size } }}
                  />
                )}
              />
            </Box>
          </Box>

          <Box border={1} borderColor={grey[300]} boxShadow={3}>
            <Box bgcolor={grey[100]} padding={1}>
              <Typography variant="body2">Currency Field</Typography>
            </Box>

            <Box padding={1} maxWidth={300}>
              <FieldWrapper
                fieldId="id"
                label="Income"
                renderField={() => (
                  <CurrencyField size={args.size} name={''} control={methods.control} decimalScale={2} />
                )}
              />
            </Box>
          </Box>

          <Box border={1} borderColor={grey[300]} boxShadow={3}>
            <Box bgcolor={grey[100]} padding={1}>
              <Typography variant="body2">Percentage Field</Typography>
            </Box>

            <Box padding={1} maxWidth={300}>
              <FieldWrapper
                fieldId="id"
                label="Customer Rate"
                renderField={() => <PercentageField size={args.size} name={''} control={methods.control} />}
              />
            </Box>
          </Box>

          <Box border={1} borderColor={grey[300]} boxShadow={3}>
            <Box bgcolor={grey[100]} padding={1}>
              <Typography variant="body2">Year Field</Typography>
            </Box>

            <Box padding={1} maxWidth={300}>
              <FieldWrapper
                fieldId="id"
                label="Year Of Manufacture"
                renderField={() => <YearField size={args.size} name={''} control={methods.control} />}
              />
            </Box>
          </Box>

          <Box border={1} borderColor={grey[300]} boxShadow={3}>
            <Box bgcolor={grey[100]} padding={1}>
              <Typography variant="body2">Month Year Field</Typography>
            </Box>

            <Box padding={1} maxWidth={300}>
              <FieldWrapper
                fieldId="id"
                label="Compliance Date"
                renderField={() => (
                  <MonthYearField slotProps={{ textField: { size: args.size } }} name={''} control={methods.control} />
                )}
              />
            </Box>
          </Box>

          <Box border={1} borderColor={grey[300]} boxShadow={3}>
            <Box bgcolor={grey[100]} padding={1}>
              <Typography variant="body2">Incrementor Field</Typography>
            </Box>

            <Box padding={1} maxWidth={300}>
              <FieldWrapper
                fieldId="id"
                label="Incrementor Field"
                renderField={() => <IncrementorField name={''} control={methods.control} />}
              />
            </Box>
          </Box>

          <Box border={1} borderColor={grey[300]} boxShadow={3}>
            <Box bgcolor={grey[100]} padding={1}>
              <Typography variant="body2">Color Input Field</Typography>
            </Box>

            <Box padding={1} maxWidth={300}>
              <FieldWrapper
                fieldId="id"
                label="Color Input Field Field"
                renderField={() => <ColorInputField value="#000000" />}
              />
            </Box>
          </Box>

          <Box border={1} borderColor={grey[300]} boxShadow={3}>
            <Box bgcolor={grey[100]} padding={1}>
              <Typography variant="body2">File Input Field</Typography>
            </Box>

            <Box padding={1} maxWidth={300}>
              <FieldWrapper
                fieldId="id"
                label="File Input Field Field"
                renderField={() => <FileInputField value={null} />}
              />
            </Box>
          </Box>

          <Box border={1} borderColor={grey[300]} boxShadow={3}>
            <Box bgcolor={grey[100]} padding={1}>
              <Typography variant="body2">DatePicker Field</Typography>
            </Box>

            <Box padding={1} maxWidth={300}>
              <FieldWrapper
                fieldId="id"
                label="Date Picker Field"
                renderField={() => <DatePickerField name={'datePicker'} control={methods.control} value={null} />}
              />
            </Box>
          </Box>
        </Stack>
      </>
    );
  },
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=2618%3A351966&mode=dev',
    },
  },
};
