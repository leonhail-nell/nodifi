import { KeyValue, LayoutGrid } from '@/components';

export const AccountPersonalInformation = ({ user }: { user: App.Data.UserData }) => {
  return (
    <LayoutGrid container columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6 }}>
      <KeyValue keyText={'Full Name'} valueText={user.name} />
      <KeyValue keyText={'Username'} valueText={user.username} />
      <KeyValue keyText={'Email Address'} valueText={user.email} />
    </LayoutGrid>
  );
};
