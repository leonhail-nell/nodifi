import RemoveCircleOutline from '@mui/icons-material/RemoveCircleOutline';
import {
  Autocomplete,
  Button,
  IconButton,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  TextField,
  Typography,
} from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import { useFormContext } from 'react-hook-form';
import { Modal } from '../../../../constants';
import { useModal } from '../../../../hooks';
import { SaveScenarioFacilitySchemaType } from '../../../../schemas';
import { StyledTableRow } from '../../../Tables/StyledTableRow.component';
import { EditScenarioSecurityDrawer } from './EditScenarioSecurityDrawer.component';

interface FacilitySecuritiesProps {
  scenario: Omit<
    App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioData,
    'debtServicingBusinesses'
  >;
}

export const FacilitySecurities = ({ scenario }: FacilitySecuritiesProps) => {
  const { watch, setValue } = useFormContext<SaveScenarioFacilitySchemaType>();

  const securities = watch('securities');

  const selectableSecurities = useMemo(
    () => scenario.securities.filter((s) => !securities?.includes(s.id)),
    [securities, scenario?.securities]
  );

  const selectedSecurities = useMemo(
    () =>
      scenario.securities
        .filter((s) => securities?.includes(s.id))
        .sort((a, b) => securities.indexOf(a.id) - securities.indexOf(b.id)),
    [securities, scenario?.securities]
  );

  const [security, setSecurity] =
    useState<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioSecurityData>();
  const [openSecurityDrawer] = useModal(Modal.EditScenarioSecurityDrawer);

  const handleAddEditSecurity = useCallback(
    (security?: App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioSecurityData) => {
      setSecurity(security);
      openSecurityDrawer();
    },
    [openSecurityDrawer]
  );

  const handleCreateSecurity = useCallback(
    (security: App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioSecurityData) => {
      setValue('securities', [...securities, security.id]);
    },
    [setValue, securities]
  );

  return (
    <>
      <Stack spacing={2}>
        <TableContainer>
          <Table data-testid="facilities-securities-table">
            <TableHead>
              <TableRow sx={{ cursor: 'auto' }}>
                <TableCell>Description</TableCell>
                <TableCell>Owner</TableCell>
                <TableCell>Comments</TableCell>
                <TableCell></TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {selectedSecurities.length > 0 ? (
                selectedSecurities.map((security) => (
                  <TableRow key={security.id} onClick={() => handleAddEditSecurity(security)}>
                    <TableCell width={'25%'}>
                      <Stack direction="row" spacing={1}>
                        <Typography>{security.descriptionWithKey}</Typography>
                      </Stack>
                    </TableCell>
                    <TableCell width={'20%'}>
                      <Typography>{security.ownerName}</Typography>
                    </TableCell>
                    <TableCell>
                      <Typography
                        sx={{
                          display: '-webkit-box',
                          overflow: 'hidden',
                          WebkitBoxOrient: 'vertical',
                          WebkitLineClamp: 2,
                        }}
                      >
                        {security.comments}
                      </Typography>
                    </TableCell>
                    <TableCell align={'right'}>
                      <IconButton
                        data-testid="remove-security"
                        size="small"
                        disableTouchRipple
                        onClick={(ev) => {
                          setValue(
                            'securities',
                            securities.filter((id) => id !== security.id)
                          );
                          ev.stopPropagation();
                        }}
                      >
                        <RemoveCircleOutline fontSize="small" />
                      </IconButton>
                    </TableCell>
                  </TableRow>
                ))
              ) : (
                <StyledTableRow>
                  <TableCell colSpan={6}>
                    <Typography>No attached securities.</Typography>
                  </TableCell>
                </StyledTableRow>
              )}
            </TableBody>
          </Table>
        </TableContainer>

        <Stack mb={2} spacing={2} direction="row">
          <Autocomplete
            sx={{ flexGrow: 1 }}
            isOptionEqualToValue={(option, value) => option.id === value.id}
            getOptionLabel={(option) => option.label}
            getOptionKey={(option) => option.id}
            value={null}
            blurOnSelect
            clearOnBlur
            onChange={(_, data) => data && setValue('securities', [...securities, data.id])}
            options={
              selectableSecurities.map((option) => ({
                id: option.id,
                label: `${option.descriptionWithKey} - ${option.ownerName}`,
              })) ?? []
            }
            renderInput={(params) => (
              <TextField name="addSecurity" {...params} placeholder="Select Existing Security" />
            )}
          />

          <Button variant="light" onClick={() => handleAddEditSecurity()}>
            Create Security
          </Button>
        </Stack>
      </Stack>

      <EditScenarioSecurityDrawer security={security} onCreate={handleCreateSecurity} />
    </>
  );
};
