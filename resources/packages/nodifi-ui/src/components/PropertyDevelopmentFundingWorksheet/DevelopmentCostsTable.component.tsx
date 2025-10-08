import { Table, TableBody, TableCell, TableHead, TableRow, Typography } from '@mui/material';
import { formatCurrency } from '@nodifi/utils';
import { useFormContext } from 'react-hook-form';
import { PropertyDevelopmentFundingWorksheetSchemaType } from '../../schemas';
import { CalculatorTableContainer } from '../common/CalculatorTableContainer.component';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { AcquisitionRows } from './AcquisitionRows.component';
import { CalculatedSubtotalRow } from './CalculatedSubtotalRow.component';
import { DevelopmentRows } from './DevelopmentRows.component';

interface DevelopmentCostsTableProps {
  developmentCostsTotal?: App.Calculators.PropertyDevelopmentFundingWorksheets.Data.DevelopmentCostsTotal;
}

export const DevelopmentCostsTable = ({ developmentCostsTotal }: DevelopmentCostsTableProps) => {
  const {
    control,
    formState: { errors },
  } = useFormContext<{ input: PropertyDevelopmentFundingWorksheetSchemaType }>();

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
            <AcquisitionRows developmentCostsTotal={developmentCostsTotal} />

            <DevelopmentRows developmentCostsTotal={developmentCostsTotal} />

            <TableRow>
              <TableCell>GST</TableCell>
              <TableCell align={'right'}>
                <FieldWrapper
                  fieldId={'gstTotalCost'}
                  error={!!errors.input?.developmentCosts?.gst?.totalCost}
                  errorMessage={errors.input?.developmentCosts?.gst?.totalCost?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.developmentCosts.gst.totalCost`}
                      name={`input.developmentCosts.gst.totalCost`}
                      placeholder={'0'}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell align={'right'}>
                <FieldWrapper
                  fieldId={'gstContribution'}
                  error={!!errors.input?.developmentCosts?.gst?.contributions}
                  errorMessage={errors.input?.developmentCosts?.gst?.contributions?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.developmentCosts.gst.contributions`}
                      name={`input.developmentCosts.gst.contributions`}
                      placeholder={'0'}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell align={'right'}>
                {developmentCostsTotal?.gst?.bankFunding?.currency ?? formatCurrency(0, 0)}
              </TableCell>
              <TableCell align={'right'}>
                {developmentCostsTotal?.gst?.perUnit?.currency ?? formatCurrency(0, 0)}
              </TableCell>
            </TableRow>

            <TableRow>
              <TableCell>Capitalised Interest</TableCell>
              <TableCell align={'right'}>
                <FieldWrapper
                  fieldId={'interestTotalCost'}
                  error={!!errors.input?.developmentCosts?.capitalisedInterest?.totalCost}
                  errorMessage={errors.input?.developmentCosts?.capitalisedInterest?.totalCost?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.developmentCosts.capitalisedInterest.totalCost`}
                      name={`input.developmentCosts.capitalisedInterest.totalCost`}
                      placeholder={'0'}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell align={'right'}>
                <FieldWrapper
                  fieldId={'interestContribution'}
                  error={!!errors.input?.developmentCosts?.capitalisedInterest?.contributions}
                  errorMessage={errors.input?.developmentCosts?.capitalisedInterest?.contributions?.message}
                  disableHelperText
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.developmentCosts.capitalisedInterest.contributions`}
                      name={`input.developmentCosts.capitalisedInterest.contributions`}
                      placeholder={'0'}
                      error={error}
                    />
                  )}
                />
              </TableCell>
              <TableCell align={'right'}>
                {developmentCostsTotal?.capitalisedInterest?.bankFunding?.currency ?? formatCurrency(0, 0)}
              </TableCell>
              <TableCell align={'right'}>
                {developmentCostsTotal?.capitalisedInterest?.perUnit?.currency ?? formatCurrency(0, 0)}
              </TableCell>
            </TableRow>

            <CalculatedSubtotalRow
              label={'Total Development Costs'}
              additionalLabel={'inc(GST)'}
              value={developmentCostsTotal?.totalDevelopmentCostsSubtotal}
            />
          </TableBody>
        </Table>
      </CalculatorTableContainer>
    </>
  );
};
