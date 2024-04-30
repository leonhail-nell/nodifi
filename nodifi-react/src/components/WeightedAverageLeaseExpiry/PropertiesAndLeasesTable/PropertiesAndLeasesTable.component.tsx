import { CalculatorTableContainer, CurrencyField, FieldWrapper, MaskedNumberField, StyledTableRow } from '@/components';
import { Add, DeleteOutlineSharp } from '@mui/icons-material';
import {
  Button,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableFooter,
  TableHead,
  TextField,
  Typography,
} from '@mui/material';
import { useCallback } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { WeightedAverageLeaseExpiryFormSchemaType } from '../WeightedAverageLeaseExpiry.schema';

export interface PropertiesAndLeasesTableProps {
  leaseTotals?: App.Calculators.WALE.Data.LeaseTotal[];
}

export const PropertiesAndLeasesTable = ({ leaseTotals }: PropertiesAndLeasesTableProps) => {
  const {
    control,
    register,
    formState: { errors },
  } = useFormContext<{ input: WeightedAverageLeaseExpiryFormSchemaType }>();

  const {
    fields: leases,
    append: appendLeaseField,
    remove: removeLeaseField,
  } = useFieldArray({
    control,
    name: 'input.leases',
  });

  const handleAddFieldArray = useCallback(() => {
    appendLeaseField(
      {
        address: '',
        lettableArea: '',
        annualRent: '',
        remainingTerm: '',
      },
      { shouldFocus: true }
    );
  }, [appendLeaseField]);

  const handleRemoveFieldArray = useCallback(
    (index: number) => {
      removeLeaseField(index);
    },
    [removeLeaseField]
  );

  return (
    <>
      <Typography variant={'h3'}>Properties and Leases</Typography>

      <CalculatorTableContainer sx={{ width: '100%' }}>
        <Table data-testid={'leaseTable'}>
          <TableHead>
            <StyledTableRow>
              <TableCell size={'small'} width={375}>
                Lease
              </TableCell>
              <TableCell size={'small'} align={'right'}>
                Lettable Area
              </TableCell>
              <TableCell size={'small'} align={'center'} width={80}>
                Area %
              </TableCell>
              <TableCell size={'small'} align={'right'}>
                Annual Rent
              </TableCell>
              <TableCell size={'small'} align={'center'} width={80}>
                Rent %
              </TableCell>
              <TableCell size={'small'} align={'center'}>
                Remaining Lease Term
              </TableCell>
              <TableCell width={55} />
            </StyledTableRow>
          </TableHead>
          <TableBody>
            {leases.map((field, index) => (
              <StyledTableRow key={field.id}>
                <TableCell size={'small'}>
                  <FieldWrapper
                    fieldId={'address'}
                    error={!!errors.input?.leases?.[index]?.address}
                    errorMessage={errors.input?.leases?.[index]?.address?.message}
                    disableHelperText
                    renderField={(error) => (
                      <TextField id={'address'} {...register(`input.leases.${index}.address`)} error={error} />
                    )}
                  />
                </TableCell>
                <TableCell size={'small'}>
                  <FieldWrapper
                    fieldId={'lettableArea'}
                    error={!!errors.input?.leases?.[index]?.lettableArea}
                    errorMessage={errors.input?.leases?.[index]?.lettableArea?.message}
                    disableHelperText
                    renderField={(error) => (
                      <MaskedNumberField
                        id={'lettableArea'}
                        name={`input.leases.${index}.lettableArea`}
                        control={control}
                        error={error}
                        suffix={'m²'}
                      />
                    )}
                  />
                </TableCell>
                <TableCell size={'small'} align={'right'}>
                  {leaseTotals?.[index]?.areaPercentage ?? 0}%
                </TableCell>
                <TableCell size={'small'}>
                  <FieldWrapper
                    fieldId={'annualRent'}
                    error={!!errors.input?.leases?.[index]?.annualRent}
                    errorMessage={errors.input?.leases?.[index]?.annualRent?.message}
                    disableHelperText
                    renderField={(error) => (
                      <CurrencyField
                        id={'annualRent'}
                        name={`input.leases.${index}.annualRent`}
                        control={control}
                        error={error}
                        placeholder={''}
                      />
                    )}
                  />
                </TableCell>
                <TableCell size={'small'} align={'right'}>
                  {leaseTotals?.[index]?.annualRentPercentage ?? 0}%
                </TableCell>
                <TableCell size={'small'}>
                  <Stack direction={'row'} spacing={2} alignItems={'center'}>
                    <FieldWrapper
                      fieldId={'remainingLease'}
                      error={!!errors.input?.leases?.[index]?.remainingTerm}
                      errorMessage={errors.input?.leases?.[index]?.remainingTerm?.message}
                      disableHelperText
                      renderField={(error) => (
                        <MaskedNumberField
                          id={'remainingLease'}
                          name={`input.leases.${index}.remainingTerm`}
                          control={control}
                          error={error}
                          suffix={'years'}
                        />
                      )}
                    />
                    <Typography width={130}>{leaseTotals?.[index]?.remainingTermMonths ?? 0} months</Typography>
                  </Stack>
                </TableCell>
                <TableCell>
                  <Button
                    variant={'text'}
                    onClick={() => handleRemoveFieldArray(index)}
                    sx={{ minWidth: 'auto', p: 0 }}
                  >
                    <DeleteOutlineSharp fontSize={'small'} color={'error'} />
                  </Button>
                </TableCell>
              </StyledTableRow>
            ))}
          </TableBody>
          <TableFooter
            sx={{
              '& .MuiTableCell-root': {
                background: 'none !important',
                border: 'none !important',
              },
              '& .MuiTableRow-root': {
                '&:hover': {
                  background: 'none !important',
                  cursor: 'auto',
                },
              },
            }}
          >
            <StyledTableRow>
              <TableCell></TableCell>
              <TableCell></TableCell>
              <TableCell></TableCell>
              <TableCell></TableCell>
              <TableCell></TableCell>
              <TableCell colSpan={2} align={'right'}>
                <Button variant={'light'} startIcon={<Add />} onClick={handleAddFieldArray}>
                  Lease
                </Button>
              </TableCell>
            </StyledTableRow>
          </TableFooter>
        </Table>
      </CalculatorTableContainer>
    </>
  );
};
