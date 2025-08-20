import { FormControlLabel, Link, Stack, Typography } from '@mui/material';
import { Control, FieldErrors } from 'react-hook-form';
import { DocumentCollectionPrivacyFormSchema } from '../../schemas';
import { UnorderedList, UnorderedListItem } from '../common/UnorderedList.component';
import { CheckboxField } from '../Forms/CheckboxField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

interface DocumenCollectionPrivacyProps {
  individuals: App.DocumentCollection.Data.Responses.SubjectData[];
  control: Control<DocumentCollectionPrivacyFormSchema>;
  errors: FieldErrors<DocumentCollectionPrivacyFormSchema>;
}

export const DocumentCollectionPrivacy = ({ individuals, control, errors }: DocumenCollectionPrivacyProps) => {
  return (
    <Stack spacing={2}>
      <Typography variant="body2">Privacy Consent</Typography>

      <Stack>
        <Typography>
          This document upload request asks for information relating to the following individuals:
        </Typography>

        <UnorderedList>
          {individuals.map((individual) => (
            <UnorderedListItem key={individual.id}>
              <Typography variant="body2" display="inline">
                {individual.name}
              </Typography>
            </UnorderedListItem>
          ))}
        </UnorderedList>
      </Stack>

      <FieldWrapper
        fieldId={'isPrivacyAccepted'}
        error={!!errors.isPrivacyAccepted}
        errorMessage={errors.isPrivacyAccepted?.message}
        renderField={() => (
          <FormControlLabel
            sx={{ padding: 1 }}
            control={<CheckboxField control={control} name="isPrivacyAccepted" />}
            label={
              <Typography>
                All individuals associated with the documents being uploaded agree to the{' '}
                <Link href="https://lmg.broker/asset/privacy-policy" target="_blank">
                  Privacy Policy
                </Link>{' '}
                and{' '}
                <Link href="https://lmg.broker/asset/terms-and-conditions" target="_blank">
                  Terms of Use
                </Link>
              </Typography>
            }
          />
        )}
      />
    </Stack>
  );
};
