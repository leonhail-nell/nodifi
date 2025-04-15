import { TextField, ToggleButton } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { AddScenarioFormSchemaType } from '../schemas';
import { LayoutGrid } from './common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from './common/LayoutGrid/LayoutGridItem';
import { FieldWrapper } from './Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from './Forms/ToggleButtonField.component';

export type AddScenarioForm = {
  scenarioForm: AddScenarioFormSchemaType;
};

export const AddScenarioForm = ({ isCommercial }: { isCommercial: boolean }) => {
  const {
    register,
    control,
    formState: { errors },
  } = useFormContext<{ scenarioForm: AddScenarioFormSchemaType }>();

  return (
    <LayoutGrid container columnSpacing={3} rowSpacing={2} breakPoints={{ xs: 12 }}>
      <FieldWrapper
        fieldId={'name'}
        label={'Name'}
        error={!!errors.scenarioForm?.name}
        errorMessage={errors.scenarioForm?.name?.message}
        helpText={'This is a name to help you identify a scenario.'}
        renderField={(error) => <TextField {...register('scenarioForm.name')} error={error} />}
      />
      {isCommercial && (
        <LayoutGridItem breakPoints={{ xs: 12, md: 6 }}>
          <FieldWrapper
            fieldId={'abn'}
            label={'ABN'}
            error={!!errors.scenarioForm?.abn}
            errorMessage={errors.scenarioForm?.abn?.message}
            renderField={(error) => <TextField {...register('scenarioForm.abn')} error={error} />}
          />
        </LayoutGridItem>
      )}
      {isCommercial && (
        <LayoutGridItem breakPoints={{ xs: 12, md: 6 }}>
          <FieldWrapper
            fieldId={'gstRegistered'}
            label={'Registered for GST?'}
            error={!!errors.scenarioForm?.gstRegistered}
            errorMessage={errors.scenarioForm?.gstRegistered?.message}
            renderField={() => (
              <ToggleButtonField id={'gstRegistered'} name={'scenarioForm.gstRegistered'} control={control} exclusive>
                <ToggleButton value={true}>Yes</ToggleButton>
                <ToggleButton value={false}>No</ToggleButton>
              </ToggleButtonField>
            )}
          />
        </LayoutGridItem>
      )}
      {isCommercial && (
        <FieldWrapper
          fieldId={'financesAvailable'}
          label={'Finances Available'}
          error={!!errors.scenarioForm?.financesAvailable}
          errorMessage={errors.scenarioForm?.financesAvailable?.message}
          helpText={'Please detail what financial or supporting documentation is available, if any.'}
          renderField={(error) => (
            <TextField {...register('scenarioForm.financesAvailable')} multiline rows={2} error={error} />
          )}
        />
      )}
      <FieldWrapper
        fieldId={'scenarioDescription'}
        label={'Scenario Description'}
        error={!!errors.scenarioForm?.scenarioDescription}
        errorMessage={errors.scenarioForm?.scenarioDescription?.message}
        helpText={
          'This provides the LMG Asset Finance Referral Hub the basics of the scenario such as what the applicant is looking to purchase.'
        }
        renderField={(error) => (
          <TextField {...register('scenarioForm.scenarioDescription')} multiline rows={2} error={error} />
        )}
      />
      <FieldWrapper
        fieldId={'strengths'}
        label={'Strengths'}
        error={!!errors.scenarioForm?.strengths}
        errorMessage={errors.scenarioForm?.strengths?.message}
        helpText={'List any factors you see as being strengths for the application.'}
        renderField={(error) => <TextField {...register('scenarioForm.strengths')} multiline rows={2} error={error} />}
      />
      <FieldWrapper
        fieldId={'concerns'}
        label={'Concerns'}
        error={!!errors.scenarioForm?.concerns}
        errorMessage={errors.scenarioForm?.concerns?.message}
        helpText={
          'List any issues you feel are a concern for the application that may impact the ability for the loan to be approved.'
        }
        renderField={(error) => <TextField {...register('scenarioForm.concerns')} multiline rows={2} error={error} />}
      />
      <FieldWrapper
        fieldId={'additionalInformation'}
        label={'Additional Information'}
        error={!!errors.scenarioForm?.additionalInformation}
        errorMessage={errors.scenarioForm?.additionalInformation?.message}
        helpText={
          'Please provide any additional information you feel is relevant to the application so the LMG Asset Finance team can best answer the scenario.'
        }
        renderField={(error) => (
          <TextField {...register('scenarioForm.additionalInformation')} multiline rows={2} error={error} />
        )}
      />
    </LayoutGrid>
  );
};
