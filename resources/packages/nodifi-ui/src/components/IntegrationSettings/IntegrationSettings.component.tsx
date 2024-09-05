import { CalculatorTableContainer, IntegrationSettingsDescription } from '@/components';
import { IntegrationSettingsApplicationType, LenderLogosFromSlug, OtherLenderConnectorsLogo } from '@/constants';
import { TypeOfIntegrationSettingsApplicationType } from '@/types';
import { Check, Close } from '@mui/icons-material';
import { Box, Chip, Stack, Table, TableBody, TableCell, TableHead, TableRow, Typography } from '@mui/material';
import { memo, useCallback } from 'react';

const IntegrationSettingsApplicationTypeIcon = memo(
  ({
    connectorType,
    type,
  }: {
    connectorType: App.AccountSettings.Integrations.Data.Responses.ConnectorTypeData;
    type: TypeOfIntegrationSettingsApplicationType;
  }) => {
    const checkApplicationType = useCallback(
      (type: TypeOfIntegrationSettingsApplicationType) => connectorType.features.indexOf(type) !== -1,
      [connectorType]
    );

    return checkApplicationType(type) ? (
      <Check fontSize={'small'} color={'success'} />
    ) : (
      <Close fontSize={'small'} color={'error'} />
    );
  }
);

interface IntegrationSettingsProps {
  integration: App.AccountSettings.Integrations.Data.Responses.IntegrationData;
}

export const IntegrationSettings = ({ integration }: IntegrationSettingsProps) => {
  return (
    <Stack spacing={3}>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Box
          component={'img'}
          maxWidth={256}
          maxHeight={32}
          src={
            integration.connectorType.isLenderIntegration
              ? LenderLogosFromSlug[integration.connectorType.lenderSlug]
              : OtherLenderConnectorsLogo[integration.connectorType.slug]
          }
        />
        <Chip
          size="small"
          sx={(theme) => ({
            backgroundColor: integration.connector ? theme.palette.success.lighter : theme.palette.error.lighter,
            color: integration.connector ? theme.palette.success.main : theme.palette.error.main,
          })}
          label={integration.connector ? 'Enabled' : 'Disabled'}
        />
      </Stack>
      {integration.connectorType.isLenderIntegration && (
        <Stack spacing={1}>
          <Typography variant={'h6'}>Application Types Supported</Typography>
          <CalculatorTableContainer>
            <Table data-testid={'integration-settings'} stickyHeader aria-label="sticky table">
              <TableHead>
                <TableRow>
                  <TableCell width={120}>Type</TableCell>
                  <TableCell width={120}>Secured</TableCell>
                  <TableCell>Unsecured</TableCell>
                </TableRow>
              </TableHead>
              <TableBody>
                <TableRow>
                  <TableCell>Consumer</TableCell>
                  <TableCell>
                    <IntegrationSettingsApplicationTypeIcon
                      connectorType={integration.connectorType}
                      type={IntegrationSettingsApplicationType.ConsumerSecured}
                    />
                  </TableCell>
                  <TableCell>
                    <IntegrationSettingsApplicationTypeIcon
                      connectorType={integration.connectorType}
                      type={IntegrationSettingsApplicationType.ConsumerUnsecured}
                    />
                  </TableCell>
                </TableRow>
                <TableRow>
                  <TableCell>Commercial</TableCell>
                  <TableCell>
                    <IntegrationSettingsApplicationTypeIcon
                      connectorType={integration.connectorType}
                      type={IntegrationSettingsApplicationType.CommercialSecured}
                    />
                  </TableCell>
                  <TableCell>
                    <IntegrationSettingsApplicationTypeIcon
                      connectorType={integration.connectorType}
                      type={IntegrationSettingsApplicationType.CommercialUnsecured}
                    />
                  </TableCell>
                </TableRow>
              </TableBody>
            </Table>
          </CalculatorTableContainer>
        </Stack>
      )}
      <Stack spacing={1}>
        <Typography variant={'h6'}>Credentials</Typography>
        {/* TODO: Add form here with correct fields. */}
      </Stack>
      <Stack spacing={1}>
        <Typography variant={'h6'}>How to obtain credentials</Typography>
        <IntegrationSettingsDescription connector={integration.connectorType.slug} />
      </Stack>
    </Stack>
  );
};
