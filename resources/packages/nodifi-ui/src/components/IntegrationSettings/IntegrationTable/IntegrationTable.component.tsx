import { CalculatorTableContainer } from '@/components/common';
import {
  KeyOfLenderLogosFromSlug,
  KeyOfOtherLenderConnectorsLogo,
  LenderLogosFromSlug,
  OtherLenderConnectorsLogo,
} from '@/constants';
import { Box, Chip, Stack, Table, TableBody, TableCell, TableHead, TableRow, Typography } from '@mui/material';
import { useMemo } from 'react';

export const IntegrationTable = ({
  connectorTypes,
  userConnectors,
  onRowClick,
}: {
  connectorTypes?: App.Data.Integrations.ConnectorType[];
  userConnectors?: App.Data.Integrations.Connector[];
  onRowClick: (data: App.Data.Integrations.ConnectorType) => void;
}) => {
  const activeConnectors = useMemo(() => userConnectors?.map((connector) => connector.type.slug), [userConnectors]);

  const lenderConnectorTypes = useMemo(
    () => connectorTypes?.filter((connectorType) => connectorType.lenderSlug !== null),
    [connectorTypes]
  );

  const otherConnectorTypes = useMemo(
    () => connectorTypes?.filter((connectorType) => connectorType.lenderSlug === null),
    [connectorTypes]
  );

  const duplicateLender = useMemo(
    () =>
      connectorTypes
        ?.filter((item, index, self) => self.findIndex((t) => t.lenderSlug === item.lenderSlug) !== index)
        .map((item) => item.lenderSlug),
    [connectorTypes]
  );

  return (
    <Stack spacing={4}>
      <Stack spacing={1}>
        <Typography variant={'h4'}>Lenders</Typography>
        <CalculatorTableContainer>
          <Table data-testid={'lender-integration-table'} stickyHeader aria-label="sticky table">
            <TableHead>
              <TableRow>
                <TableCell width={200}>Lender</TableCell>
                <TableCell />
                <TableCell width={120}>API Status</TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {lenderConnectorTypes?.map((lender) => (
                <TableRow key={lender.id} onClick={() => onRowClick(lender)}>
                  <TableCell>
                    <Box
                      component={'img'}
                      maxWidth={100}
                      maxHeight={25}
                      sx={{ display: 'block' }}
                      src={LenderLogosFromSlug[lender.lenderSlug as KeyOfLenderLogosFromSlug]}
                    ></Box>
                  </TableCell>
                  <TableCell>
                    {duplicateLender?.includes(lender.lenderSlug)
                      ? lender.features.map((feature) => (
                          <Chip key={`${feature}-${lender.id}`} size="small" label={feature} />
                        ))
                      : null}
                  </TableCell>
                  <TableCell>
                    <Chip
                      size="small"
                      variant={activeConnectors?.includes(lender.slug) ? 'success' : 'error'}
                      label={activeConnectors?.includes(lender.slug) ? 'Enabled' : 'Disabled'}
                    />
                  </TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </CalculatorTableContainer>
      </Stack>

      {!!otherConnectorTypes?.length && (
        <Stack spacing={1}>
          <Typography variant={'h4'}>Other Integrations</Typography>
          <CalculatorTableContainer>
            <Table data-testid={'other-lender-integration-table'} stickyHeader aria-label="sticky table">
              <TableHead>
                <TableRow>
                  <TableCell width={200}>Integration</TableCell>
                  <TableCell />
                  <TableCell width={120}>API Status</TableCell>
                </TableRow>
              </TableHead>
              <TableBody>
                {otherConnectorTypes?.map((lender) => (
                  <TableRow key={lender.id} onClick={() => onRowClick(lender)}>
                    <TableCell>
                      <Box
                        component={'img'}
                        maxWidth={100}
                        maxHeight={25}
                        sx={{ display: 'block' }}
                        src={OtherLenderConnectorsLogo[lender.slug as KeyOfOtherLenderConnectorsLogo]}
                      ></Box>
                    </TableCell>
                    <TableCell />
                    <TableCell>
                      <Chip
                        size="small"
                        variant={activeConnectors?.includes(lender.slug) ? 'success' : 'error'}
                        label={activeConnectors?.includes(lender.slug) ? 'Enabled' : 'Disabled'}
                      />
                    </TableCell>
                  </TableRow>
                ))}
              </TableBody>
            </Table>
          </CalculatorTableContainer>
        </Stack>
      )}
    </Stack>
  );
};
