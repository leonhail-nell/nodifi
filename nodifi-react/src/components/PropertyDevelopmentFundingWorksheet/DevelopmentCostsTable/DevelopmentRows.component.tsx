import {
  CalculatedSubtotalRow,
  CurrencyField,
  DevelopmentRowsProps,
  FieldWrapper,
  MAX_MONETARY_VALUE,
  PropertyDevelopmentFundingWorksheetSchemaType,
} from '@/components';
import { formatCurrency } from '@/utils';
import { TableCell, TableRow } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const DevelopmentRows = ({ developmentCostsTotal }: DevelopmentRowsProps) => {
  const {
    control,
    formState: { errors },
  } = useFormContext<PropertyDevelopmentFundingWorksheetSchemaType>();

  return (
    <>
      <TableRow>
        <TableCell>Construction Costs</TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'constructionTotalCost'}
            error={!!errors.developmentCosts?.development?.constructionCosts?.totalCost}
            errorMessage={errors.developmentCosts?.development?.constructionCosts?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.constructionCosts.totalCost`}
                name={`developmentCosts.development.constructionCosts.totalCost`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'constructionContribution'}
            error={!!errors.developmentCosts?.development?.constructionCosts?.contributions}
            errorMessage={errors.developmentCosts?.development?.constructionCosts?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.constructionCosts.contributions`}
                name={`developmentCosts.development.constructionCosts.contributions`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.constructionCosts.bankFunding?.currency ?? formatCurrency(0, 0)}
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.constructionCosts.perUnit?.currency ?? formatCurrency(0, 0)}
        </TableCell>
      </TableRow>

      <TableRow>
        <TableCell>Contingency</TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'contingencyTotalCost'}
            error={!!errors.developmentCosts?.development?.contingency?.totalCost}
            errorMessage={errors.developmentCosts?.development?.contingency?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.contingency.totalCost`}
                name={`developmentCosts.development.contingency.totalCost`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'contingencyContribution'}
            error={!!errors.developmentCosts?.development?.contingency?.contributions}
            errorMessage={errors.developmentCosts?.development?.contingency?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.contingency.contributions`}
                name={`developmentCosts.development.contingency.contributions`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.contingency.bankFunding?.currency ?? formatCurrency(0, 0)}
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.contingency.perUnit?.currency ?? formatCurrency(0, 0)}
        </TableCell>
      </TableRow>

      <TableRow>
        <TableCell>Council Fees</TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'councilFeesTotalCost'}
            error={!!errors.developmentCosts?.development?.councilFees?.totalCost}
            errorMessage={errors.developmentCosts?.development?.councilFees?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.councilFees.totalCost`}
                name={`developmentCosts.development.councilFees.totalCost`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'councilFeesContribution'}
            error={!!errors.developmentCosts?.development?.councilFees?.contributions}
            errorMessage={errors.developmentCosts?.development?.councilFees?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.councilFees.contributions`}
                name={`developmentCosts.development.councilFees.contributions`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.councilFees.bankFunding?.currency ?? formatCurrency(0, 0)}
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.councilFees.perUnit?.currency ?? formatCurrency(0, 0)}
        </TableCell>
      </TableRow>

      <TableRow>
        <TableCell>Statutory Costs</TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'statutoryTotalCost'}
            error={!!errors.developmentCosts?.development?.statutoryCosts?.totalCost}
            errorMessage={errors.developmentCosts?.development?.statutoryCosts?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.statutoryCosts.totalCost`}
                name={`developmentCosts.development.statutoryCosts.totalCost`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'statutoryContribution'}
            error={!!errors.developmentCosts?.development?.statutoryCosts?.contributions}
            errorMessage={errors.developmentCosts?.development?.statutoryCosts?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.statutoryCosts.contributions`}
                name={`developmentCosts.development.statutoryCosts.contributions`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.statutoryCosts.bankFunding?.currency ?? formatCurrency(0, 0)}
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.statutoryCosts.perUnit?.currency ?? formatCurrency(0, 0)}
        </TableCell>
      </TableRow>

      <TableRow>
        <TableCell>Consultants (QS & Valuation)</TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'consultantsTotalCost'}
            error={!!errors.developmentCosts?.development?.consultants?.totalCost}
            errorMessage={errors.developmentCosts?.development?.consultants?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.consultants.totalCost`}
                name={`developmentCosts.development.consultants.totalCost`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'consultantsContribution'}
            error={!!errors.developmentCosts?.development?.consultants?.contributions}
            errorMessage={errors.developmentCosts?.development?.consultants?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.consultants.contributions`}
                name={`developmentCosts.development.consultants.contributions`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.consultants.bankFunding?.currency ?? formatCurrency(0, 0)}
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.consultants.perUnit?.currency ?? formatCurrency(0, 0)}
        </TableCell>
      </TableRow>

      <TableRow>
        <TableCell>Strata Costs</TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'strataTotalCost'}
            error={!!errors.developmentCosts?.development?.strataCosts?.totalCost}
            errorMessage={errors.developmentCosts?.development?.strataCosts?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.strataCosts.totalCost`}
                name={`developmentCosts.development.strataCosts.totalCost`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'strataContribution'}
            error={!!errors.developmentCosts?.development?.strataCosts?.contributions}
            errorMessage={errors.developmentCosts?.development?.strataCosts?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.strataCosts.contributions`}
                name={`developmentCosts.development.strataCosts.contributions`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.strataCosts.bankFunding?.currency ?? formatCurrency(0, 0)}
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.strataCosts.perUnit?.currency ?? formatCurrency(0, 0)}
        </TableCell>
      </TableRow>

      <TableRow>
        <TableCell>Management Fees</TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'managementFeesTotalCost'}
            error={!!errors.developmentCosts?.development?.managementFees?.totalCost}
            errorMessage={errors.developmentCosts?.development?.managementFees?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.managementFees.totalCost`}
                name={`developmentCosts.development.managementFees.totalCost`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'managementFeesContribution'}
            error={!!errors.developmentCosts?.development?.managementFees?.contributions}
            errorMessage={errors.developmentCosts?.development?.managementFees?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.managementFees.contributions`}
                name={`developmentCosts.development.managementFees.contributions`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.managementFees.bankFunding?.currency ?? formatCurrency(0, 0)}
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.managementFees.perUnit?.currency ?? formatCurrency(0, 0)}
        </TableCell>
      </TableRow>

      <TableRow>
        <TableCell>Marketing</TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'marketingTotalCost'}
            error={!!errors.developmentCosts?.development?.marketing?.totalCost}
            errorMessage={errors.developmentCosts?.development?.marketing?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.marketing.totalCost`}
                name={`developmentCosts.development.marketing.totalCost`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'marketingContribution'}
            error={!!errors.developmentCosts?.development?.marketing?.contributions}
            errorMessage={errors.developmentCosts?.development?.marketing?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.marketing.contributions`}
                name={`developmentCosts.development.marketing.contributions`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.marketing.bankFunding?.currency ?? formatCurrency(0, 0)}
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.marketing.perUnit?.currency ?? formatCurrency(0, 0)}
        </TableCell>
      </TableRow>

      <TableRow>
        <TableCell>Selling Costs</TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'sellingCostsTotalCost'}
            error={!!errors.developmentCosts?.development?.sellingCosts?.totalCost}
            errorMessage={errors.developmentCosts?.development?.sellingCosts?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.sellingCosts.totalCost`}
                name={`developmentCosts.development.sellingCosts.totalCost`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'sellingCostsContribution'}
            error={!!errors.developmentCosts?.development?.sellingCosts?.contributions}
            errorMessage={errors.developmentCosts?.development?.sellingCosts?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.sellingCosts.contributions`}
                name={`developmentCosts.development.sellingCosts.contributions`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.sellingCosts.bankFunding?.currency ?? formatCurrency(0, 0)}
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.sellingCosts.perUnit?.currency ?? formatCurrency(0, 0)}
        </TableCell>
      </TableRow>

      <TableRow>
        <TableCell>Financing Costs</TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'financingCostsTotalCost'}
            error={!!errors.developmentCosts?.development?.financingCosts?.totalCost}
            errorMessage={errors.developmentCosts?.development?.financingCosts?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.financingCosts.totalCost`}
                name={`developmentCosts.development.financingCosts.totalCost`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'financingCostsContribution'}
            error={!!errors.developmentCosts?.development?.financingCosts?.contributions}
            errorMessage={errors.developmentCosts?.development?.financingCosts?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.financingCosts.contributions`}
                name={`developmentCosts.development.financingCosts.contributions`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.financingCosts.bankFunding?.currency ?? formatCurrency(0, 0)}
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.financingCosts.perUnit?.currency ?? formatCurrency(0, 0)}
        </TableCell>
      </TableRow>

      <TableRow>
        <TableCell>Open Space Fees</TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'openSpaceFeesTotalCost'}
            error={!!errors.developmentCosts?.development?.openSpaceFees?.totalCost}
            errorMessage={errors.developmentCosts?.development?.openSpaceFees?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.openSpaceFees.totalCost`}
                name={`developmentCosts.development.openSpaceFees.totalCost`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'openSpaceFeesContribution'}
            error={!!errors.developmentCosts?.development?.openSpaceFees?.contributions}
            errorMessage={errors.developmentCosts?.development?.openSpaceFees?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.openSpaceFees.contributions`}
                name={`developmentCosts.development.openSpaceFees.contributions`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.openSpaceFees.bankFunding?.currency ?? formatCurrency(0, 0)}
        </TableCell>
        <TableCell align={'right'}>
          {developmentCostsTotal?.openSpaceFees.perUnit?.currency ?? formatCurrency(0, 0)}
        </TableCell>
      </TableRow>

      <CalculatedSubtotalRow
        label={'Development Subtotal'}
        additionalLabel={'(exGst)'}
        value={developmentCostsTotal?.developmentSubtotal}
        showPadding
      />
    </>
  );
};
