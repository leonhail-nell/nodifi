import {
  CalculatedSubtotalRow,
  CurrencyField,
  FieldWrapper,
  MAX_MONETARY_VALUE,
  PropertyDevelopmentFundingWorksheetSchemaType,
} from '@/components';
import { formatCurrency } from '@/utils';
import { TableCell, TableRow } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const AcquisitionRows = () => {
  const {
    watch,
    control,
    formState: { errors },
  } = useFormContext<PropertyDevelopmentFundingWorksheetSchemaType>();

  const developmentCosts = watch('developmentCosts');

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
            error={!!errors.developmentCosts?.acquisition?.landValuation?.contribution}
            errorMessage={errors.developmentCosts?.acquisition?.landValuation?.contribution?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.acquisition.landValuation.contribution`}
                name={`developmentCosts.acquisition.landValuation.contribution`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {formatCurrency(developmentCosts.acquisition.landValuation.bankFunding, 0)}
        </TableCell>
        <TableCell align={'right'}>{formatCurrency(developmentCosts.acquisition.landValuation.perUnit, 0)}</TableCell>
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
            error={!!errors.developmentCosts?.acquisition?.acquisitionCosts?.contribution}
            errorMessage={errors.developmentCosts?.acquisition?.acquisitionCosts?.contribution?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.acquisition.acquisitionCosts.contribution`}
                name={`developmentCosts.acquisition.acquisitionCosts.contribution`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {formatCurrency(developmentCosts.acquisition.acquisitionCosts.bankFunding, 0)}
        </TableCell>
        <TableCell align={'right'}>
          {formatCurrency(developmentCosts.acquisition.acquisitionCosts.perUnit, 0)}
        </TableCell>
      </TableRow>
      <TableRow>
        <TableCell>Development Approval Costs</TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'developmentApprovalTotalCost'}
            error={!!errors.developmentCosts?.acquisition?.developmentApprovalCosts?.totalCost}
            errorMessage={errors.developmentCosts?.acquisition?.developmentApprovalCosts?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.acquisition.developmentApprovalCosts.totalCost`}
                name={`developmentCosts.acquisition.developmentApprovalCosts.totalCost`}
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
            error={!!errors.developmentCosts?.acquisition?.developmentApprovalCosts?.contribution}
            errorMessage={errors.developmentCosts?.acquisition?.developmentApprovalCosts?.contribution?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.acquisition.developmentApprovalCosts.contribution`}
                name={`developmentCosts.acquisition.developmentApprovalCosts.contribution`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {formatCurrency(developmentCosts.acquisition.developmentApprovalCosts.bankFunding, 0)}
        </TableCell>
        <TableCell align={'right'}>
          {formatCurrency(developmentCosts.acquisition.developmentApprovalCosts.perUnit, 0)}
        </TableCell>
      </TableRow>
      <TableRow>
        <TableCell>Other</TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'otherTotalCost'}
            error={!!errors.developmentCosts?.acquisition?.other?.totalCost}
            errorMessage={errors.developmentCosts?.acquisition?.other?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.acquisition.other.totalCost`}
                name={`developmentCosts.acquisition.other.totalCost`}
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
            error={!!errors.developmentCosts?.acquisition?.other?.contribution}
            errorMessage={errors.developmentCosts?.acquisition?.other?.contribution?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.acquisition.other.contribution`}
                name={`developmentCosts.acquisition.other.contribution`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>{formatCurrency(developmentCosts.acquisition.other.bankFunding, 0)}</TableCell>
        <TableCell align={'right'}>{formatCurrency(developmentCosts.acquisition.other.perUnit, 0)}</TableCell>
      </TableRow>

      <CalculatedSubtotalRow label={'Acquisition Subtotal'} value={developmentCosts.acquisition.acquisitionSubtotal} />
    </>
  );
};
