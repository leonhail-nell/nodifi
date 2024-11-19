import { PageLoader } from '@/components';
import { useEntitiesLayoutRoute, useRoleTree } from '@/hooks';
import { NodifiEnumKindsPart } from '@/types/enums';
import { Autocomplete, Box, ListItem, Stack, TextField } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import { Outlet, useNavigate, useParams } from 'react-router-dom';

export const EntitiesLayout = () => {
  const { application, structure } = useParams();
  const { data: roleTree, isLoading } = useRoleTree(application);
  const { isRoute } = useEntitiesLayoutRoute();
  const [selected, setSelected] = useState(structure);
  const navigate = useNavigate();

  const hasMultipleStructures = useMemo(
    () => !isRoute && roleTree?.structures && roleTree.structures.length > 1,
    [isRoute, roleTree]
  );

  const getOptionLabel = useCallback((option: App.ApplicationForms.RoleTree.Data.Responses.NodeData) => {
    return `${option.kind.id === NodifiEnumKindsPart.Applicant ? 'Primary Entity' : option.meta.purpose} - ${option.entity.name}`;
  }, []);

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <Stack height={'100%'}>
      {hasMultipleStructures && (
        <Stack mt={4} direction="row" justifyContent="flex-end">
          <Autocomplete
            options={roleTree?.structures ?? []}
            fullWidth
            sx={{ maxWidth: 320 }}
            disableClearable
            value={roleTree?.structures.find((role) => role.id === selected)}
            getOptionLabel={getOptionLabel}
            isOptionEqualToValue={(option, value) => option.id === value.id}
            onChange={(_, value) => navigate(`../` + value.id)}
            renderOption={(props, option) => (
              <ListItem {...props} disablePadding>
                {getOptionLabel(option)}
              </ListItem>
            )}
            renderInput={(params) => <TextField {...params} />}
          />
        </Stack>
      )}
      <Box
        sx={{
          padding: 0,
          width: '100%',
          height: '100%',
          display: 'flex',
          justifyContent: 'center',
          alignItems: 'center',
        }}
      >
        <Outlet context={[setSelected, roleTree]} />
      </Box>
    </Stack>
  );
};
