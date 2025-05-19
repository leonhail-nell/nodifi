import { TextField } from '@mui/material';
import { AccountSettingsLayout, LayoutGrid, LayoutGridItem } from '../..';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

type AccountDetailsProps = {
  firstName?: string | null;
  lastName?: string | null;
  email?: string;
};

export const AccountDetails = ({ firstName, lastName, email }: AccountDetailsProps) => {
  return (
    <AccountSettingsLayout title={'Account Details'}>
      <LayoutGrid breakPoints={{ xs: 6 }} columnSpacing={2} sx={{ width: '100%' }}>
        <FieldWrapper
          fieldId={'firstName'}
          label={'First Name'}
          renderField={(_, id) => <TextField fullWidth disabled id={id} value={firstName ?? ''} />}
        />

        <FieldWrapper
          fieldId={'lastName'}
          label={'Last Name'}
          renderField={(_, id) => <TextField fullWidth disabled id={id} value={lastName ?? ''} />}
        />

        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'email'}
            label={'Email'}
            renderField={(_, id) => <TextField fullWidth disabled id={id} value={email ?? ''} />}
          />
        </LayoutGridItem>
      </LayoutGrid>
    </AccountSettingsLayout>
  );
};
