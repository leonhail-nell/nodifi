import {
  CalculatedSubtotalRow,
  CurrencyField,
  DevelopmentRowsProps,
  FieldWrapper,
  MAX_MONETARY_VALUE,
} from '@/components';
import { PropertyDevelopmentFundingWorksheetSchemaType } from '@/schemas';
import { formatCurrency } from '@/utils';
import { TableCell, TableRow } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const DevelopmentRows = ({ developmentCostsTotal }: DevelopmentRowsProps) => {
  const {
    control,
    formState: { errors },
  } = useFormContext<{ input: PropertyDevelopmentFundingWorksheetSchemaType }>();

  return (
    <>
      <TableRow>
        <TableCell>Construction Costs</TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'constructionTotalCost'}
            error={!!errors.input?.developmentCosts?.development?.constructionCosts?.totalCost}
            errorMessage={errors.input?.developmentCosts?.development?.constructionCosts?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.constructionCosts.totalCost`}
                name={`input.developmentCosts.development.constructionCosts.totalCost`}
                placeholder={'0'}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'constructionContribution'}
            error={!!errors.input?.developmentCosts?.development?.constructionCosts?.contributions}
            errorMessage={errors.input?.developmentCosts?.development?.constructionCosts?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.constructionCosts.contributions`}
                name={`input.developmentCosts.development.constructionCosts.contributions`}
                placeholder={'0'}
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
            error={!!errors.input?.developmentCosts?.development?.contingency?.totalCost}
            errorMessage={errors.input?.developmentCosts?.development?.contingency?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.contingency.totalCost`}
                name={`input.developmentCosts.development.contingency.totalCost`}
                placeholder={'0'}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'contingencyContribution'}
            error={!!errors.input?.developmentCosts?.development?.contingency?.contributions}
            errorMessage={errors.input?.developmentCosts?.development?.contingency?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.contingency.contributions`}
                name={`input.developmentCosts.development.contingency.contributions`}
                placeholder={'0'}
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
            error={!!errors.input?.developmentCosts?.development?.councilFees?.totalCost}
            errorMessage={errors.input?.developmentCosts?.development?.councilFees?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.councilFees.totalCost`}
                name={`input.developmentCosts.development.councilFees.totalCost`}
                placeholder={'0'}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'councilFeesContribution'}
            error={!!errors.input?.developmentCosts?.development?.councilFees?.contributions}
            errorMessage={errors.input?.developmentCosts?.development?.councilFees?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.councilFees.contributions`}
                name={`input.developmentCosts.development.councilFees.contributions`}
                placeholder={'0'}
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
            error={!!errors.input?.developmentCosts?.development?.statutoryCosts?.totalCost}
            errorMessage={errors.input?.developmentCosts?.development?.statutoryCosts?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.statutoryCosts.totalCost`}
                name={`input.developmentCosts.development.statutoryCosts.totalCost`}
                placeholder={'0'}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'statutoryContribution'}
            error={!!errors.input?.developmentCosts?.development?.statutoryCosts?.contributions}
            errorMessage={errors.input?.developmentCosts?.development?.statutoryCosts?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.statutoryCosts.contributions`}
                name={`input.developmentCosts.development.statutoryCosts.contributions`}
                placeholder={'0'}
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
            error={!!errors.input?.developmentCosts?.development?.consultants?.totalCost}
            errorMessage={errors.input?.developmentCosts?.development?.consultants?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.consultants.totalCost`}
                name={`input.developmentCosts.development.consultants.totalCost`}
                placeholder={'0'}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'consultantsContribution'}
            error={!!errors.input?.developmentCosts?.development?.consultants?.contributions}
            errorMessage={errors.input?.developmentCosts?.development?.consultants?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.consultants.contributions`}
                name={`input.developmentCosts.development.consultants.contributions`}
                placeholder={'0'}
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
            error={!!errors.input?.developmentCosts?.development?.strataCosts?.totalCost}
            errorMessage={errors.input?.developmentCosts?.development?.strataCosts?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.strataCosts.totalCost`}
                name={`input.developmentCosts.development.strataCosts.totalCost`}
                placeholder={'0'}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'strataContribution'}
            error={!!errors.input?.developmentCosts?.development?.strataCosts?.contributions}
            errorMessage={errors.input?.developmentCosts?.development?.strataCosts?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.strataCosts.contributions`}
                name={`input.developmentCosts.development.strataCosts.contributions`}
                placeholder={'0'}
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
            error={!!errors.input?.developmentCosts?.development?.managementFees?.totalCost}
            errorMessage={errors.input?.developmentCosts?.development?.managementFees?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.managementFees.totalCost`}
                name={`input.developmentCosts.development.managementFees.totalCost`}
                placeholder={'0'}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'managementFeesContribution'}
            error={!!errors.input?.developmentCosts?.development?.managementFees?.contributions}
            errorMessage={errors.input?.developmentCosts?.development?.managementFees?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.managementFees.contributions`}
                name={`input.developmentCosts.development.managementFees.contributions`}
                placeholder={'0'}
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
            error={!!errors.input?.developmentCosts?.development?.marketing?.totalCost}
            errorMessage={errors.input?.developmentCosts?.development?.marketing?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.marketing.totalCost`}
                name={`input.developmentCosts.development.marketing.totalCost`}
                placeholder={'0'}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'marketingContribution'}
            error={!!errors.input?.developmentCosts?.development?.marketing?.contributions}
            errorMessage={errors.input?.developmentCosts?.development?.marketing?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.marketing.contributions`}
                name={`input.developmentCosts.development.marketing.contributions`}
                placeholder={'0'}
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
            error={!!errors.input?.developmentCosts?.development?.sellingCosts?.totalCost}
            errorMessage={errors.input?.developmentCosts?.development?.sellingCosts?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.sellingCosts.totalCost`}
                name={`input.developmentCosts.development.sellingCosts.totalCost`}
                placeholder={'0'}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'sellingCostsContribution'}
            error={!!errors.input?.developmentCosts?.development?.sellingCosts?.contributions}
            errorMessage={errors.input?.developmentCosts?.development?.sellingCosts?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.sellingCosts.contributions`}
                name={`input.developmentCosts.development.sellingCosts.contributions`}
                placeholder={'0'}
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
            error={!!errors.input?.developmentCosts?.development?.financingCosts?.totalCost}
            errorMessage={errors.input?.developmentCosts?.development?.financingCosts?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.financingCosts.totalCost`}
                name={`input.developmentCosts.development.financingCosts.totalCost`}
                placeholder={'0'}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'financingCostsContribution'}
            error={!!errors.input?.developmentCosts?.development?.financingCosts?.contributions}
            errorMessage={errors.input?.developmentCosts?.development?.financingCosts?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.financingCosts.contributions`}
                name={`input.developmentCosts.development.financingCosts.contributions`}
                placeholder={'0'}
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
            error={!!errors.input?.developmentCosts?.development?.openSpaceFees?.totalCost}
            errorMessage={errors.input?.developmentCosts?.development?.openSpaceFees?.totalCost?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.openSpaceFees.totalCost`}
                name={`input.developmentCosts.development.openSpaceFees.totalCost`}
                placeholder={'0'}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          <FieldWrapper
            fieldId={'openSpaceFeesContribution'}
            error={!!errors.input?.developmentCosts?.development?.openSpaceFees?.contributions}
            errorMessage={errors.input?.developmentCosts?.development?.openSpaceFees?.contributions?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`input.developmentCosts.development.openSpaceFees.contributions`}
                name={`input.developmentCosts.development.openSpaceFees.contributions`}
                placeholder={'0'}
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
