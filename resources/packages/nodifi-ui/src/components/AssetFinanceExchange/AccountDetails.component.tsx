import { TextField, Typography } from '@mui/material';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const AccountDetails = ({ user }: { user: App.Data.UserData }) => {
  return (
    <LayoutGrid breakPoints={{ xs: 12, sm: 4 }} sx={{ mb: 4 }}>
      <Typography variant={'h6'}>Account Details</Typography>
      <LayoutGridItem breakPoints={{ xs: 12, sm: 8 }}>
        <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} rowSpacing={3} columnSpacing={3}>
          <FieldWrapper
            fieldId="firstName"
            label="First Name"
            renderField={() => <TextField value={user.firstName} fullWidth disabled />}
          />
          <FieldWrapper
            fieldId="lastName"
            label="Last Name"
            renderField={() => <TextField value={user.lastName} fullWidth disabled />}
          />
          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <FieldWrapper
              fieldId="email"
              label="Email"
              renderField={() => <TextField value={user.email} fullWidth disabled />}
            />
          </LayoutGridItem>
        </LayoutGrid>
      </LayoutGridItem>
    </LayoutGrid>
  );
};
