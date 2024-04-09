import {
  AcquisitionRowsProps,
  CalculatedSubtotalRow,
  CurrencyField,
  FieldWrapper,
  MAX_MONETARY_VALUE,
  PropertyDevelopmentFundingWorksheetSchemaType,
} from '@/components';
import { formatCurrency } from '@/utils';
import { TableCell, TableRow } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const AcquisitionRows = ({ developmentCostsTotal }: AcquisitionRowsProps) => {
  const {
    control,
    formState: { errors },
  } = useFormContext<PropertyDevelopmentFundingWorksheetSchemaType>();

  return (
    <>
      <TableRow>
        <TableCell>Land Valuation</TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'landValuationTotalCost'}
            error={!!errors.developmentCosts?.acquisition?.landValuation?.totalCost}
            errorMessage={errors.developmentCosts?.acquisition?.landValuation?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.acquisition.landValuation.totalCost`}
                name={`developmentCosts.acquisition.landValuation.totalCost`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'landValuationContribution'}
            error={!!errors.developmentCosts?.acquisition?.landValuation?.contributions}
            errorMessage={errors.developmentCosts?.acquisition?.landValuation?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.acquisition.landValuation.contributions`}
                name={`developmentCosts.acquisition.landValuation.contributions`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.landValuation?.bankFunding?.currency ?? formatCurrency(0, 0)}
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.landValuation?.perUnit?.currency ?? formatCurrency(0, 0)}
        </TableCell>
      </TableRow>
      <TableRow>
        <TableCell>Acquisition Costs</TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'acquisitionTotalCost'}
            error={!!errors.developmentCosts?.acquisition?.acquisitionCosts?.totalCost}
            errorMessage={errors.developmentCosts?.acquisition?.acquisitionCosts?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.acquisition.acquisitionCosts.totalCost`}
                name={`developmentCosts.acquisition.acquisitionCosts.totalCost`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'acquisitionContribution'}
            error={!!errors.developmentCosts?.acquisition?.acquisitionCosts?.contributions}
            errorMessage={errors.developmentCosts?.acquisition?.acquisitionCosts?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.acquisition.acquisitionCosts.contributions`}
                name={`developmentCosts.acquisition.acquisitionCosts.contributions`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.acquisitionCosts?.bankFunding?.currency ?? formatCurrency(0, 0)}
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.acquisitionCosts?.perUnit?.currency ?? formatCurrency(0, 0)}
        </TableCell>
      </TableRow>
      <TableRow>
        <TableCell>Development Approval Costs</TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'developmentApprovalTotalCost'}
            error={!!errors.developmentCosts?.acquisition?.approvalCosts?.totalCost}
            errorMessage={errors.developmentCosts?.acquisition?.approvalCosts?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.acquisition.approvalCosts.totalCost`}
                name={`developmentCosts.acquisition.approvalCosts.totalCost`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'developmentApprovalCostsContribution'}
            error={!!errors.developmentCosts?.acquisition?.approvalCosts?.contributions}
            errorMessage={errors.developmentCosts?.acquisition?.approvalCosts?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.acquisition.approvalCosts.contributions`}
                name={`developmentCosts.acquisition.approvalCosts.contributions`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.approvalCosts?.bankFunding?.currency ?? formatCurrency(0, 0)}
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.approvalCosts?.perUnit?.currency ?? formatCurrency(0, 0)}
        </TableCell>
      </TableRow>
      <TableRow>
        <TableCell>Other</TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'otherTotalCost'}
            error={!!errors.developmentCosts?.acquisition?.otherCosts?.totalCost}
            errorMessage={errors.developmentCosts?.acquisition?.otherCosts?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.acquisition.otherCosts.totalCost`}
                name={`developmentCosts.acquisition.otherCosts.totalCost`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'otherContribution'}
            error={!!errors.developmentCosts?.acquisition?.otherCosts?.contributions}
            errorMessage={errors.developmentCosts?.acquisition?.otherCosts?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.acquisition.otherCosts.contributions`}
                name={`developmentCosts.acquisition.otherCosts.contributions`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.otherCosts?.bankFunding?.currency ?? formatCurrency(0, 0)}
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.otherCosts?.perUnit?.currency ?? formatCurrency(0, 0)}
        </TableCell>
      </TableRow>

      <CalculatedSubtotalRow label={'Acquisition Subtotal'} value={developmentCostsTotal?.acquisitionSubtotal} />
    </>
  );
};
