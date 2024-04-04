import {
  AcquisitionRows,
  CalculatedSubtotalRow,
  CalculatorTableContainer,
  CurrencyField,
  DevelopmentRows,
  FieldWrapper,
  MAX_MONETARY_VALUE,
  PropertyDevelopmentFundingWorksheetSchemaType,
} from '@/components';
import { formatCurrency } from '@/utils';
import { Table, TableBody, TableCell, TableHead, TableRow, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const DevelopmentCostsTable = () => {
  const {
    watch,
    control,
    formState: { errors },
  } = useFormContext<PropertyDevelopmentFundingWorksheetSchemaType>();

  const developmentCosts = watch('developmentCosts');

  return (
    <>
      <Typography variant={'h3'}>Development Costs</Typography>
      <Typography>Please enter all values exclusive of GST.</Typography>

      <CalculatorTableContainer sx={{ width: '100%' }}>
        <Table data-testid={'propertyTable'}>
          <TableHead>
            <TableRow>
              <TableCell size={'small'} width={375}>
                Type
              </TableCell>
              <TableCell size={'small'} align={'right'}>
                Total Cost
              </TableCell>
              <TableCell size={'small'} align={'right'}>
                Contribution
              </TableCell>
              <TableCell size={'small'} align={'right'}>
                Bank Funding
              </TableCell>
              <TableCell size={'small'} align={'right'}>
                Per Lot/Unit
              </TableCell>
            </TableRow>
          </TableHead>
          <TableBody>
            <AcquisitionRows />

            <DevelopmentRows />

            <TableRow>
              <TableCell>GST</TableCell>
              <TableCell align={'right'}>
                <FieldWrapper
                  fieldId={'gstTotalCost'}
                  error={!!errors.developmentCosts?.gst?.totalCost}
                  errorMessage={errors.developmentCosts?.gst?.totalCost?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`developmentCosts.gst.totalCost`}
                      name={`developmentCosts.gst.totalCost`}
                      placeholder={''}
                      error={error}
                      maxValue={MAX_MONETARY_VALUE}
                    />
                  )}
                />
              </TableCell>
              <TableCell align={'right'}>
                <FieldWrapper
                  fieldId={'gstContribution'}
                  error={!!errors.developmentCosts?.gst?.contribution}
                  errorMessage={errors.developmentCosts?.gst?.contribution?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`developmentCosts.gst.contribution`}
                      name={`developmentCosts.gst.contribution`}
                      placeholder={''}
                      error={error}
                      maxValue={MAX_MONETARY_VALUE}
                    />
                  )}
                />
              </TableCell>
              <TableCell align={'right'}>{formatCurrency(developmentCosts.gst.bankFunding, 0)}</TableCell>
              <TableCell align={'right'}>{formatCurrency(developmentCosts.gst.perUnit, 0)}</TableCell>
            </TableRow>

            <TableRow>
              <TableCell>Capitalised Interest</TableCell>
              <TableCell align={'right'}>
                <FieldWrapper
                  fieldId={'interestTotalCost'}
                  error={!!errors.developmentCosts?.capitalisedInterest?.totalCost}
                  errorMessage={errors.developmentCosts?.capitalisedInterest?.totalCost?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`developmentCosts.capitalisedInterest.totalCost`}
                      name={`developmentCosts.capitalisedInterest.totalCost`}
                      placeholder={''}
                      error={error}
                      maxValue={MAX_MONETARY_VALUE}
                    />
                  )}
                />
              </TableCell>
              <TableCell align={'right'}>
                <FieldWrapper
                  fieldId={'interestContribution'}
                  error={!!errors.developmentCosts?.capitalisedInterest?.contribution}
                  errorMessage={errors.developmentCosts?.capitalisedInterest?.contribution?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`developmentCosts.capitalisedInterest.contribution`}
                      name={`developmentCosts.capitalisedInterest.contribution`}
                      placeholder={''}
                      error={error}
                      maxValue={MAX_MONETARY_VALUE}
                    />
                  )}
                />
              </TableCell>
              <TableCell align={'right'}>
                {formatCurrency(developmentCosts.capitalisedInterest.bankFunding, 0)}
              </TableCell>
              <TableCell align={'right'}>{formatCurrency(developmentCosts.capitalisedInterest.perUnit, 0)}</TableCell>
            </TableRow>

            <CalculatedSubtotalRow
              label={'Total Development Costs'}
              additionalLabel={'inc(GST)'}
              value={developmentCosts.totalDevelopmentCosts}
            />
          </TableBody>
        </Table>
      </CalculatorTableContainer>
    </>
  );
};
