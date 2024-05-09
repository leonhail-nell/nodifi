import {
  AcquisitionRowsProps,
  CalculatedSubtotalRow,
  CurrencyField,
  FieldWrapper,
  MAX_MONETARY_VALUE,
} from '@/components';
import { PropertyDevelopmentFundingWorksheetSchemaType } from '@/schemas';
import { formatCurrency } from '@/utils';
import { TableCell, TableRow } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const AcquisitionRows = ({ developmentCostsTotal }: AcquisitionRowsProps) => {
  const {
    control,
    formState: { errors },
  } = useFormContext<{ input: PropertyDevelopmentFundingWorksheetSchemaType }>();

  return (
    <>
      <TableRow>
        <TableCell>Land Valuation</TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'landValuationTotalCost'}
            error={!!errors.input?.developmentCosts?.acquisition?.landValuation?.totalCost}
            errorMessage={errors.input?.developmentCosts?.acquisition?.landValuation?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.acquisition.landValuation.totalCost`}
                name={`input.developmentCosts.acquisition.landValuation.totalCost`}
                placeholder={'0'}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'landValuationContribution'}
            error={!!errors.input?.developmentCosts?.acquisition?.landValuation?.contributions}
            errorMessage={errors.input?.developmentCosts?.acquisition?.landValuation?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.acquisition.landValuation.contributions`}
                name={`input.developmentCosts.acquisition.landValuation.contributions`}
                placeholder={'0'}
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
            error={!!errors.input?.developmentCosts?.acquisition?.acquisitionCosts?.totalCost}
            errorMessage={errors.input?.developmentCosts?.acquisition?.acquisitionCosts?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.acquisition.acquisitionCosts.totalCost`}
                name={`input.developmentCosts.acquisition.acquisitionCosts.totalCost`}
                placeholder={'0'}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'acquisitionContribution'}
            error={!!errors.input?.developmentCosts?.acquisition?.acquisitionCosts?.contributions}
            errorMessage={errors.input?.developmentCosts?.acquisition?.acquisitionCosts?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.acquisition.acquisitionCosts.contributions`}
                name={`input.developmentCosts.acquisition.acquisitionCosts.contributions`}
                placeholder={'0'}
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
            error={!!errors.input?.developmentCosts?.acquisition?.approvalCosts?.totalCost}
            errorMessage={errors.input?.developmentCosts?.acquisition?.approvalCosts?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.acquisition.approvalCosts.totalCost`}
                name={`input.developmentCosts.acquisition.approvalCosts.totalCost`}
                placeholder={'0'}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'developmentApprovalCostsContribution'}
            error={!!errors.input?.developmentCosts?.acquisition?.approvalCosts?.contributions}
            errorMessage={errors.input?.developmentCosts?.acquisition?.approvalCosts?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.acquisition.approvalCosts.contributions`}
                name={`input.developmentCosts.acquisition.approvalCosts.contributions`}
                placeholder={'0'}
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
            error={!!errors.input?.developmentCosts?.acquisition?.otherCosts?.totalCost}
            errorMessage={errors.input?.developmentCosts?.acquisition?.otherCosts?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.acquisition.otherCosts.totalCost`}
                name={`input.developmentCosts.acquisition.otherCosts.totalCost`}
                placeholder={'0'}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'otherContribution'}
            error={!!errors.input?.developmentCosts?.acquisition?.otherCosts?.contributions}
            errorMessage={errors.input?.developmentCosts?.acquisition?.otherCosts?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.acquisition.otherCosts.contributions`}
                name={`input.developmentCosts.acquisition.otherCosts.contributions`}
                placeholder={'0'}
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
