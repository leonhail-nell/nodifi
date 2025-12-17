import { Stack, TextField } from '@mui/material';
import { Control, Controller, UseFormRegister } from 'react-hook-form';
import { useNavigate } from 'react-router';
import { EditScenarioSchemaType } from '../../../schemas';
import { BorrowingEntities } from '../../Blocks/CommercialLending/Scenarios/BorrowingEntities.component';
import { CommentaryFields } from '../../Blocks/CommercialLending/Scenarios/CommentaryFields.component';
import { DebtServicingRatios } from '../../Blocks/CommercialLending/Scenarios/DebtServicingRatios.component';
import { SecuritiesTable } from '../../Blocks/CommercialLending/Scenarios/SecuritiesTable.component';
import { UseOfFundsTable } from '../../Blocks/CommercialLending/Scenarios/UseOfFundsTable.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { TextEditorField } from '../../Forms/TextEditorField/TextEditorField.component';

interface EditScenarioFormProps {
  availableScorecards?: App.Calculators.FinancialScorecards.Data.Responses.ScorecardData[];
  availableBorrowingEntities?: App.ApplicationForms.Data.Responses.BorrowerData[];
  debtRatios?: App.ApplicationForms.CommercialScenarios.Data.Responses.DebtServicingRatios.DebtServicingRatioOutput;
  scenario?: Omit<
    App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioData,
    'debtServicingScorecards'
  >;
  control: Control<EditScenarioSchemaType>;
  register: UseFormRegister<EditScenarioSchemaType>;
  onAddBorrowingEntity: () => void;
  onEditSecurity: (
    security?: App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioSecurityData
  ) => void;
}

export const EditScenarioForm = ({
  availableScorecards,
  debtRatios,
  scenario,
  availableBorrowingEntities,
  control,
  register,
  onAddBorrowingEntity,
  onEditSecurity,
}: EditScenarioFormProps) => {
  const navigate = useNavigate();

  return (
    <Stack spacing={2}>
      <FieldWrapper
        fieldId={'scenarioName'}
        label={'Scenario Name'}
        renderField={() => <TextField id={'scenarioName'} {...register('name')} />}
      />

      <FieldWrapper
        fieldId={'scenarioDescription'}
        label={'Scenario Description'}
        renderField={(error) => (
          <Controller
            control={control}
            name={'description'}
            render={({ field }) => (
              <TextEditorField
                {...field}
                error={error}
                editable={true}
                sx={(theme) => ({
                  minHeight: theme.spacing(25),
                })}
              />
            )}
          />
        )}
      />

      <BorrowingEntities
        borrowingEntities={scenario?.entities}
        totalExistingAmountFinanced={scenario?.totalExistingAmountFinanced}
        totalExistingMonthlyRepayment={scenario?.totalExistingMonthlyRepayment}
        totalProposedAmountFinanced={scenario?.totalProposedAmountFinanced}
        totalProposedMonthlyRepayment={scenario?.totalProposedMonthlyRepayment}
        totalFacilityCount={scenario?.totalFacilityCount}
        addBorrowingEntityButtonProps={{
          onClick: onAddBorrowingEntity,
          disabled: availableBorrowingEntities?.length === 0,
        }}
        onClickBorrowingEntity={(entity) => {
          navigate(`./${entity.id}`);
        }}
      />

      <UseOfFundsTable
        totalAdditionalFunds={scenario?.totalAdditionalFunds}
        totalAmountFinanced={scenario?.totalAmountFinanced}
        sourcesOfAdditionalFunds={scenario?.sourcesOfAdditionalFunds}
      />

      <SecuritiesTable securities={scenario?.securities} onClickAddEditSecurity={onEditSecurity} />

      <DebtServicingRatios
        debtRatios={debtRatios}
        scorecards={availableScorecards}
        hasConsolidatedGroup={scenario?.hasConsolidatedGroup}
        hasSummarisedFinancials={scenario?.hasSummarisedFinancials}
      />

      <CommentaryFields />
    </Stack>
  );
};
