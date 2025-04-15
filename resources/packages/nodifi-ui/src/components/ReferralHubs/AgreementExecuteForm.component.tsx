import { Button, FormControlLabel, Stack } from '@mui/material';
import { Control, FormProvider, UseFormReturn } from 'react-hook-form';
import { ReferralHubAgreementSchemaType } from '../../schemas';
import { CheckboxField } from '../Forms/CheckboxField.component';

type AgreementExecuteFormProps = {
  methods: UseFormReturn<ReferralHubAgreementSchemaType>;
  control: Control<ReferralHubAgreementSchemaType>;
  name?: string;
  email?: string;
  disabled: boolean;
  hideExecuteForm?: boolean;
  onExecute: () => void;
};

export const AgreementExecuteForm = ({
  methods,
  control,
  name,
  email,
  disabled,
  hideExecuteForm = false,
  onExecute,
}: AgreementExecuteFormProps) => {
  if (hideExecuteForm) return null;

  return (
    <Stack direction={'row'} spacing={2} justifyContent={'space-between'}>
      <FormProvider {...methods}>
        <FormControlLabel
          label={`I ${name} (${email}) am authorised to accept this agreement and agree to the terms.`}
          control={<CheckboxField name={'accept'} control={control} />}
        />
        <Button variant={'contained'} disabled={!disabled} onClick={onExecute}>
          Accept Agreement
        </Button>
      </FormProvider>
    </Stack>
  );
};
