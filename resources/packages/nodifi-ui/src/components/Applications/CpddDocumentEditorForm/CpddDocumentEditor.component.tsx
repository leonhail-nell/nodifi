import { FieldWrapper, KeyValue, LayoutGrid, LayoutGridItem } from '@/components';
import { CpddDocumentSchemaType } from '@/schemas';
import { Alert, AlertTitle, Stack, TextField, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

type CPDDDocumentEditorFormProps = {
  clientPreferences?: App.Enablement.Data.Responses.ClientPreferencesData;
  priorities?: string;
  primaryLender?: App.Enablement.Data.Responses.LenderDetailsData;
};

export const CpddDocumentEditorForm = ({
  clientPreferences,
  priorities,
  primaryLender,
}: CPDDDocumentEditorFormProps) => {
  const {
    register,
    formState: { errors },
  } = useFormContext<CpddDocumentSchemaType>();

  return (
    <Stack spacing={2}>
      <Typography variant={'h5'}>Client Preferences and Priorities</Typography>

      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4, lg: 3 }}>
        <KeyValue keyText={'Loan Amount'} valueText={clientPreferences?.loanAmount.value} />
        <KeyValue keyText={'Term'} valueText={clientPreferences?.term} />
        <KeyValue keyText={'Payment'} valueText={clientPreferences?.payment.value} />
        <KeyValue keyText={'Payment Frequency'} valueText={clientPreferences?.paymentFrequency} />
        <KeyValue keyText={'Preferred Lender'} valueText={clientPreferences?.preferredLender} />
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <KeyValue keyText={'Priorities'} valueText={priorities} />
        </LayoutGridItem>
      </LayoutGrid>

      <Stack spacing={1}>
        <Stack>
          {primaryLender && (
            <Typography variant={'h6'} color={'text.secondary'}>
              {primaryLender.lender?.name}
            </Typography>
          )}
          <Typography variant={'h5'}>Primary Lender Recommendation</Typography>
          <Typography>Please provide the rationale for why this is the primary recommendation.</Typography>
        </Stack>

        {primaryLender ? (
          <LayoutGrid breakPoints={{ xs: 12, sm: 6 }}>
            <FieldWrapper
              fieldId={'recommendationReason'}
              label={'Recommendation Reason'}
              error={!!errors?.cpddDocumentEditorForm?.recommendationReason}
              errorMessage={errors?.cpddDocumentEditorForm?.recommendationReason?.message}
              renderField={(error, id) => (
                <TextField
                  id={id}
                  rows={4}
                  multiline
                  {...register('cpddDocumentEditorForm.recommendationReason')}
                  error={error}
                />
              )}
            />
          </LayoutGrid>
        ) : (
          <Alert severity="error">
            <AlertTitle sx={{ fontSize: 16 }} color={'inherit'}>
              No primary lender set.
            </AlertTitle>
            <Typography variant="body2">
              Please set a lender from either the loan details, a loan calculator or lender comparison quote.
            </Typography>
          </Alert>
        )}
      </Stack>
    </Stack>
  );
};
