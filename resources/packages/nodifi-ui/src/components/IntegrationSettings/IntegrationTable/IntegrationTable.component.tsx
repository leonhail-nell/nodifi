import {
  KeyOfLenderLogosFromSlug,
  KeyOfOtherLenderConnectorsLogo,
  LenderLogosFromSlug,
  Modal,
  OtherLenderConnectorsLogo,
} from '@/constants';
import { useModal } from '@/hooks';
import { useGetIntegrations } from '@/hooks/AccountSettings/useGetIntegrations';
import Info from '@mui/icons-material/Info';
import {
  Alert,
  Box,
  Chip,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import { IntegrationSettingsDrawer } from '../IntegrationSettingsDrawer.component';

export const IntegrationTable = () => {
  const [openModal] = useModal(Modal.IntegrationSettingsDrawer);
  const { data: integrations } = useGetIntegrations();
  const [integration, setIntegration] = useState<string>();

  const lenderIntegrations = useMemo(
    () => integrations?.filter((integration) => integration.isLenderIntegration),
    [integrations]
  );

  const otherIntegrations = useMemo(
    () => integrations?.filter((integration) => !integration.isLenderIntegration),
    [integrations]
  );

  const isDuplicateLender = useCallback(
    (integration: App.AccountSettings.Integrations.Data.Responses.IntegrationData) =>
      (integrations?.filter((i) => i.lenderSlug === integration.lenderSlug)?.length ?? 0) > 1,
    [integrations]
  );

  const handleSelectIntegration = useCallback(
    (integration: App.AccountSettings.Integrations.Data.Responses.IntegrationData) => {
      setIntegration(integration.id);
      openModal();
    },
    [openModal, setIntegration]
  );

  return (
    <Stack spacing={4}>
      <IntegrationSettingsDrawer connectorType={integration} />

      <Alert severity={'info'} icon={<Info fontSize={'small'} />} sx={{ width: '100%' }}>
        Integrations require an accreditation / agreement with the lender. Please speak to your LMG Asset Finance
        representative to discuss how to obtain accreditation.
      </Alert>

      <Stack spacing={1}>
        <Typography variant={'h4'}>Lenders</Typography>
        <TableContainer>
          <Table data-testid={'lender-integration-table'} stickyHeader aria-label="sticky table">
            <TableHead>
              <TableRow>
                <TableCell width={200}>Lender</TableCell>
                <TableCell />
                <TableCell width={120}>API Status</TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {lenderIntegrations?.map((integration) => (
                <TableRow key={integration.id} onClick={() => handleSelectIntegration(integration)}>
                  <TableCell>
                    <Box
                      component={'img'}
                      maxWidth={100}
                      maxHeight={25}
                      sx={{ display: 'block' }}
                      alt={integration.name}
                      src={LenderLogosFromSlug[integration.lenderSlug as KeyOfLenderLogosFromSlug]}
                    ></Box>
                  </TableCell>
                  <TableCell>
                    {isDuplicateLender(integration) &&
                      integration.features.map((feature) => (
                        <Chip key={`${feature}${integration.id}`} size="small" label={feature} />
                      ))}
                  </TableCell>
                  <TableCell>
                    <Chip
                      size="small"
                      variant={integration.isEnabled ? 'success' : 'error'}
                      label={integration.isEnabled ? 'Enabled' : 'Disabled'}
                    />
                  </TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </TableContainer>
      </Stack>

      {!!otherIntegrations?.length && (
        <Stack spacing={1}>
          <Typography variant={'h4'}>Other Integrations</Typography>
          <TableContainer>
            <Table data-testid={'other-lender-integration-table'} stickyHeader aria-label="sticky table">
              <TableHead>
                <TableRow>
                  <TableCell width={200}>Integration</TableCell>
                  <TableCell />
                  <TableCell width={120}>API Status</TableCell>
                </TableRow>
              </TableHead>
              <TableBody>
                {otherIntegrations?.map((integration) => (
                  <TableRow key={integration.id} onClick={() => {}}>
                    <TableCell>
                      <Box
                        component={'img'}
                        maxWidth={100}
                        maxHeight={25}
                        sx={{ display: 'block' }}
                        src={OtherLenderConnectorsLogo[integration.lenderSlug as KeyOfOtherLenderConnectorsLogo]}
                      ></Box>
                    </TableCell>
                    <TableCell />
                    <TableCell>
                      <Chip
                        size="small"
                        variant={integration.isEnabled ? 'success' : 'error'}
                        label={integration.isEnabled ? 'Enabled' : 'Disabled'}
                      />
                    </TableCell>
                  </TableRow>
                ))}
              </TableBody>
            </Table>
          </TableContainer>
        </Stack>
      )}
    </Stack>
  );
};
