import {
  KeyOfLenderLogosFromSlug,
  KeyOfOtherLenderConnectorsLogo,
  LenderLogosFromSlug,
  Modal,
  OtherLenderConnectorsLogo,
} from '@/constants';
import { useModal } from '@/hooks';
import { useGetIntegrations } from '@/hooks/AccountSettings/useGetIntegrations';
import { Info } from '@mui/icons-material';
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
  const [integration, setIntegration] = useState<App.AccountSettings.Integrations.Data.Responses.IntegrationData>();

  const lenderIntegrations = useMemo(
    () => integrations?.filter((integration) => integration.connectorType.isLenderIntegration),
    [integrations]
  );

  const otherIntegrations = useMemo(
    () => integrations?.filter((integration) => !integration.connectorType.isLenderIntegration),
    [integrations]
  );

  const isDuplicateLender = useCallback(
    (integration: App.AccountSettings.Integrations.Data.Responses.IntegrationData) =>
      (integrations?.filter((i) => i.connectorType.lenderSlug === integration.connectorType.lenderSlug)?.length ?? 0) >
      1,
    [integrations]
  );

  const handleSelectIntegration = useCallback(
    (integration: App.AccountSettings.Integrations.Data.Responses.IntegrationData) => {
      setIntegration(integration);
      openModal();
    },
    [openModal, setIntegration]
  );

  return (
    <Stack spacing={4}>
      <IntegrationSettingsDrawer integration={integration} />

      <Alert severity={'info'} icon={<Info fontSize={'small'} />} sx={{ width: '100%' }}>
        Integrations require an accreditation / agreement with the lender. Please speak to your Nodifi representative to
        discuss how to obtain accreditation.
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
                <TableRow key={integration.connectorType.id} onClick={() => handleSelectIntegration(integration)}>
                  <TableCell>
                    <Box
                      component={'img'}
                      maxWidth={100}
                      maxHeight={25}
                      sx={{ display: 'block' }}
                      alt={integration.connectorType.name}
                      src={LenderLogosFromSlug[integration.connectorType.lenderSlug as KeyOfLenderLogosFromSlug]}
                    ></Box>
                  </TableCell>
                  <TableCell>
                    {isDuplicateLender(integration) &&
                      integration.connectorType.features.map((feature) => (
                        <Chip key={`${feature}${integration.connectorType.id}`} size="small" label={feature} />
                      ))}
                  </TableCell>
                  <TableCell>
                    <Chip
                      size="small"
                      variant={integration.connector ? 'success' : 'error'}
                      label={integration.connector ? 'Enabled' : 'Disabled'}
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
                  <TableRow key={integration.connectorType.id} onClick={() => {}}>
                    <TableCell>
                      <Box
                        component={'img'}
                        maxWidth={100}
                        maxHeight={25}
                        sx={{ display: 'block' }}
                        src={
                          OtherLenderConnectorsLogo[
                            integration.connectorType.lenderSlug as KeyOfOtherLenderConnectorsLogo
                          ]
                        }
                      ></Box>
                    </TableCell>
                    <TableCell />
                    <TableCell>
                      <Chip
                        size="small"
                        variant={integration.connector ? 'success' : 'error'}
                        label={integration.connector ? 'Enabled' : 'Disabled'}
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
