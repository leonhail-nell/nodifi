import { Autocomplete, ListItem, Stack, TextField } from '@mui/material';
import { NodifiEnumKindsPart } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { Outlet, useNavigate, useParams } from 'react-router-dom';
import { PageLoader } from '../../../../../components';
import { useEntitiesLayoutRoute, useRoleTree } from '../../../../../hooks';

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
    <>
      {hasMultipleStructures && (
        <Stack mt={2} direction="row" justifyContent="flex-end">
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

      <Outlet context={[setSelected, roleTree]} />
    </>
  );
};
export default EntitiesLayout;
