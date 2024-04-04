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

export const DevelopmentRows = () => {
  const {
    watch,
    control,
    formState: { errors },
  } = useFormContext<PropertyDevelopmentFundingWorksheetSchemaType>();

  const developmentCosts = watch('developmentCosts');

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
            error={!!errors.developmentCosts?.development?.constructionCosts?.contribution}
            errorMessage={errors.developmentCosts?.development?.constructionCosts?.contribution?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.constructionCosts.contribution`}
                name={`developmentCosts.development.constructionCosts.contribution`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {formatCurrency(developmentCosts.development.constructionCosts.bankFunding, 0)}
        </TableCell>
        <TableCell align={'right'}>
          {formatCurrency(developmentCosts.development.constructionCosts.perUnit, 0)}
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
            error={!!errors.developmentCosts?.development?.contingency?.contribution}
            errorMessage={errors.developmentCosts?.development?.contingency?.contribution?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.contingency.contribution`}
                name={`developmentCosts.development.contingency.contribution`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>{formatCurrency(developmentCosts.development.contingency.bankFunding, 0)}</TableCell>
        <TableCell align={'right'}>{formatCurrency(developmentCosts.development.contingency.perUnit, 0)}</TableCell>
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
            error={!!errors.developmentCosts?.development?.councilFees?.contribution}
            errorMessage={errors.developmentCosts?.development?.councilFees?.contribution?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.councilFees.contribution`}
                name={`developmentCosts.development.councilFees.contribution`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>{formatCurrency(developmentCosts.development.councilFees.bankFunding, 0)}</TableCell>
        <TableCell align={'right'}>{formatCurrency(developmentCosts.development.councilFees.perUnit, 0)}</TableCell>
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
            error={!!errors.developmentCosts?.development?.statutoryCosts?.contribution}
            errorMessage={errors.developmentCosts?.development?.statutoryCosts?.contribution?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.statutoryCosts.contribution`}
                name={`developmentCosts.development.statutoryCosts.contribution`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {formatCurrency(developmentCosts.development.statutoryCosts.bankFunding, 0)}
        </TableCell>
        <TableCell align={'right'}>{formatCurrency(developmentCosts.development.statutoryCosts.perUnit, 0)}</TableCell>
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
            error={!!errors.developmentCosts?.development?.consultants?.contribution}
            errorMessage={errors.developmentCosts?.development?.consultants?.contribution?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.consultants.contribution`}
                name={`developmentCosts.development.consultants.contribution`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>{formatCurrency(developmentCosts.development.consultants.bankFunding, 0)}</TableCell>
        <TableCell align={'right'}>{formatCurrency(developmentCosts.development.consultants.perUnit, 0)}</TableCell>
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
            error={!!errors.developmentCosts?.development?.strataCosts?.contribution}
            errorMessage={errors.developmentCosts?.development?.strataCosts?.contribution?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.strataCosts.contribution`}
                name={`developmentCosts.development.strataCosts.contribution`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>{formatCurrency(developmentCosts.development.strataCosts.bankFunding, 0)}</TableCell>
        <TableCell align={'right'}>{formatCurrency(developmentCosts.development.strataCosts.perUnit, 0)}</TableCell>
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
            error={!!errors.developmentCosts?.development?.managementFees?.contribution}
            errorMessage={errors.developmentCosts?.development?.managementFees?.contribution?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.managementFees.contribution`}
                name={`developmentCosts.development.managementFees.contribution`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {formatCurrency(developmentCosts.development.managementFees.bankFunding, 0)}
        </TableCell>
        <TableCell align={'right'}>{formatCurrency(developmentCosts.development.managementFees.perUnit, 0)}</TableCell>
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
            error={!!errors.developmentCosts?.development?.marketing?.contribution}
            errorMessage={errors.developmentCosts?.development?.marketing?.contribution?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.marketing.contribution`}
                name={`developmentCosts.development.marketing.contribution`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>{formatCurrency(developmentCosts.development.marketing.bankFunding, 0)}</TableCell>
        <TableCell align={'right'}>{formatCurrency(developmentCosts.development.marketing.perUnit, 0)}</TableCell>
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
            error={!!errors.developmentCosts?.development?.sellingCosts?.contribution}
            errorMessage={errors.developmentCosts?.development?.sellingCosts?.contribution?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.sellingCosts.contribution`}
                name={`developmentCosts.development.sellingCosts.contribution`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {formatCurrency(developmentCosts.development.sellingCosts.bankFunding, 0)}
        </TableCell>
        <TableCell align={'right'}>{formatCurrency(developmentCosts.development.sellingCosts.perUnit, 0)}</TableCell>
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
            error={!!errors.developmentCosts?.development?.financingCosts?.contribution}
            errorMessage={errors.developmentCosts?.development?.financingCosts?.contribution?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.financingCosts.contribution`}
                name={`developmentCosts.development.financingCosts.contribution`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {formatCurrency(developmentCosts.development.financingCosts.bankFunding, 0)}
        </TableCell>
        <TableCell align={'right'}>{formatCurrency(developmentCosts.development.financingCosts.perUnit, 0)}</TableCell>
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
            error={!!errors.developmentCosts?.development?.openSpaceFees?.contribution}
            errorMessage={errors.developmentCosts?.development?.openSpaceFees?.contribution?.message}
            disableHelperText
            renderField={(error) => (
              <CurrencyField
                control={control}
                id={`developmentCosts.development.openSpaceFees.contribution`}
                name={`developmentCosts.development.openSpaceFees.contribution`}
                placeholder={''}
                error={error}
                maxValue={MAX_MONETARY_VALUE}
              />
            )}
          />
        </TableCell>
        <TableCell align={'right'}>
          {formatCurrency(developmentCosts.development.openSpaceFees.bankFunding, 0)}
        </TableCell>
        <TableCell align={'right'}>{formatCurrency(developmentCosts.development.openSpaceFees.perUnit, 0)}</TableCell>
      </TableRow>

      <CalculatedSubtotalRow
        label={'Development Subtotal'}
        additionalLabel={'(exGst)'}
        value={developmentCosts.development.developmentSubtotal}
        showPadding
      />
    </>
  );
};
