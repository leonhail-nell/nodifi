import { Chip, Stack, Typography } from '@mui/material';

export const UserRolesListType = {
  chips: 'chips',
  list: 'list',
} as const;

interface UserRolesListProps {
  type?: keyof typeof UserRolesListType;
  roles: App.Crm.Individuals.Data.Responses.IndividualRowData['roles'];
}

export const UserRolesList = ({ type, roles }: UserRolesListProps) => {
  return (
    <Stack direction={'row'} spacing={1}>
      {roles.map((role) => {
        if (type === UserRolesListType.chips) {
          return <Chip key={role} label={role} size="small" variant="info" sx={{ borderRadius: 4 }} />;
        }

        if (type === UserRolesListType.list) {
          return (
            <Typography key={role} variant="small" color="text.secondary">
              {role}
            </Typography>
          );
        }
      })}
    </Stack>
  );
};
