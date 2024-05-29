import { CurrencyField, FieldWrapper, LayoutGrid, PercentageField, ToggleButtonField } from '@/components';
import { IncomeSplitFormSchemaType } from '@/schemas';
import {
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableFooter,
  TableHead,
  TableRow,
  ToggleButton,
  Typography,
} from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const IncomeSplit = () => {
  const { control, watch } = useFormContext<IncomeSplitFormSchemaType>();

  const splitRentalIncome = watch('incomeSplit.splitRentalIncome');

  return (
    <Stack spacing={2}>
      <Stack spacing={1}>
        <Typography variant="h4">Split Income</Typography>

        <Typography>Quickly split rental income shared across multiple individuals on this application.</Typography>
      </Stack>

      <LayoutGrid spacing={2} breakPoints={{ xs: 12, md: 3 }}>
        <FieldWrapper
          fieldId={'selectExisting'}
          label={'Split Rental Income?'}
          renderField={() => (
            <ToggleButtonField
              id={'splitRentalIncome'}
              name={'incomeSplit.splitRentalIncome'}
              control={control}
              exclusive
            >
              <ToggleButton value={true}>Yes</ToggleButton>
              <ToggleButton value={false}>No</ToggleButton>
            </ToggleButtonField>
          )}
        />
      </LayoutGrid>

      {splitRentalIncome && (
        <Stack spacing={1}>
          <TableContainer>
            <Table>
              <TableHead>
                <TableRow>
                  <TableCell>Individual</TableCell>
                  <TableCell width={250}>Dollar</TableCell>
                  <TableCell width={250}>Percentage</TableCell>
                </TableRow>
              </TableHead>
              <TableBody>
                <TableRow>
                  <TableCell>
                    <Typography>John Smith</Typography>
                  </TableCell>
                  <TableCell>
                    <CurrencyField
                      control={control}
                      name={'incomeSplit.primaryApplicant.amount'}
                      fullWidth
                      shouldUnregister
                    />
                  </TableCell>
                  <TableCell>
                    <PercentageField
                      shouldUnregister
                      fullWidth
                      control={control}
                      name={'incomeSplit.primaryApplicant.percentage'}
                    />
                  </TableCell>
                </TableRow>
                <TableRow>
                  <TableCell>
                    <Typography>Jane Smith</Typography>
                  </TableCell>
                  <TableCell>
                    <CurrencyField
                      control={control}
                      name={'incomeSplit.nonBorrowingSpouse.amount'}
                      fullWidth
                      shouldUnregister
                    />
                  </TableCell>
                  <TableCell>
                    <PercentageField
                      shouldUnregister
                      fullWidth
                      control={control}
                      name={'incomeSplit.nonBorrowingSpouse.percentage'}
                    />
                  </TableCell>
                </TableRow>
              </TableBody>
              <TableFooter>
                <TableRow>
                  <TableCell>Total</TableCell>
                  <TableCell align={'right'}>
                    <Typography>$500.00</Typography>
                  </TableCell>
                  <TableCell align={'right'}>
                    <Typography>100%</Typography>
                  </TableCell>
                </TableRow>
              </TableFooter>
            </Table>
          </TableContainer>

          {true && (
            <Typography variant="small" color="error">
              Warning. Income split can not exceed the income amount.
            </Typography>
          )}
        </Stack>
      )}
    </Stack>
  );
};
