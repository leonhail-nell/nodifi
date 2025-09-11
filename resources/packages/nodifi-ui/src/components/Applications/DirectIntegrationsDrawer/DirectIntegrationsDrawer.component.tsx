import CheckIcon from '@mui/icons-material/Check';
import CloseIcon from '@mui/icons-material/Close';
import { Stack, Table, TableBody, TableCell, TableContainer, TableHead, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useParams } from 'react-router-dom';
import { BaseDrawer, Logo, PageLoader } from '../../../components';
import { BaseDrawerSizes, LenderLogosFromSlug, Modal } from '../../../constants';
import { useGetSupportedDirectIntegrations, useModal } from '../../../hooks';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

export const DirectIntegrationsDrawerIcon = ({ check }: { check: boolean }) => {
  return check ? <CheckIcon fontSize="medium" color={'success'} /> : <CloseIcon fontSize="medium" color={'error'} />;
};

export const DirectIntegrationsDrawer = () => {
  const { application } = useParams();
  const [, close, isOpen] = useModal(Modal.DirectIntegrationsDrawer);
  const { data, isFetching } = useGetSupportedDirectIntegrations(application, !!application && isOpen);

  const handleClose = useCallback(() => {
    close();
  }, [close]);

  return (
    <BaseDrawer
      title={'Supported Direct Integrations'}
      open={isOpen}
      onClose={handleClose}
      disableContentPadding
      secondaryAction={{
        text: 'Close',
        onClick: handleClose,
      }}
      size={{ sm: BaseDrawerSizes.lg }}
    >
      {isFetching ? (
        <PageLoader isLoading />
      ) : (
        <Stack spacing={2}>
          <Stack spacing={2} paddingX={3}>
            <Typography>
              The current lender set on the loan details does not have a supported direct integration at this time.
            </Typography>
            <Stack>
              <Typography variant="small">Application Setup:</Typography>
              <Typography variant="body2">{data?.applicationSetup}</Typography>
            </Stack>
          </Stack>

          <TableContainer>
            <Table>
              <TableHead>
                <StyledTableRow noCursor>
                  <TableCell>Lender</TableCell>
                  <TableCell colSpan={2}>Consumer</TableCell>
                  <TableCell colSpan={2}>Business</TableCell>
                </StyledTableRow>
              </TableHead>
              <TableBody>
                <StyledTableRow noCursor noHover>
                  <TableCell width={200} />
                  <TableCell>
                    <Typography variant={'body2'}>Secured</Typography>
                  </TableCell>
                  <TableCell>
                    <Typography variant={'body2'}>Unsecured</Typography>
                  </TableCell>
                  <TableCell>
                    <Typography variant={'body2'}>Secured</Typography>
                  </TableCell>
                  <TableCell>
                    <Typography variant={'body2'}>Unsecured</Typography>
                  </TableCell>
                </StyledTableRow>
                {data?.supportedLenders.map((lender) => (
                  <StyledTableRow noCursor noHover key={lender.slug}>
                    <TableCell>
                      <Logo
                        src={LenderLogosFromSlug[lender.slug] ?? `${import.meta.env.VITE_S3_URL}/img/no-image.png`}
                        alt={'Primary Lender Logo'}
                        maxHeight={26}
                        maxWidth={160}
                      />
                    </TableCell>
                    <TableCell>{<DirectIntegrationsDrawerIcon check={lender.supportsConsumerSecured} />}</TableCell>
                    <TableCell>{<DirectIntegrationsDrawerIcon check={lender.supportsConsumerUnsecured} />}</TableCell>
                    <TableCell>{<DirectIntegrationsDrawerIcon check={lender.supportsCommercialSecured} />}</TableCell>
                    <TableCell>{<DirectIntegrationsDrawerIcon check={lender.supportsCommercialUnsecured} />}</TableCell>
                  </StyledTableRow>
                ))}
              </TableBody>
            </Table>
          </TableContainer>
        </Stack>
      )}
    </BaseDrawer>
  );
};
