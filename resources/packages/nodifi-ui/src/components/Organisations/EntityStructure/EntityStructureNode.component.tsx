import BallotOutlined from '@mui/icons-material/BallotOutlined';
import ChevronLeft from '@mui/icons-material/ChevronLeft';
import DeleteOutline from '@mui/icons-material/DeleteOutline';
import PrivacyTipOutlined from '@mui/icons-material/PrivacyTipOutlined';
import { IconButton, Stack, styled, Typography } from '@mui/material';
import { EnablementEnumsIndividualDetailsStatus, TypeOfEnablementEnumsIndividualDetailsStatus } from '@nodifi/types';
import { NODE_HEIGHT, NODE_WIDTH } from '@nodifi/utils';
import { ReactNode } from 'react';
import { EntityStructureNodeData } from '../../../types';

interface INode {
  data: EntityStructureNodeData;
  onClick?: () => void;
  onClickBack?: () => void;
  onClickDelete?: (node: EntityStructureNodeData) => void;
  fixedWidth?: boolean;
  roleTreeNode?: boolean;
  showBackButton?: boolean;
  hideDeleteAction?: boolean;
  renderTopHandle?: ReactNode;
  renderBottomHandle?: ReactNode;
  renderControl?: false | ReactNode;
}

const NodeBack = ({ onClick }: { onClick?: () => void }) => {
  return (
    <Stack
      onClick={onClick}
      position={'relative'}
      width={50}
      right={-4}
      padding={1}
      alignItems={'center'}
      justifyContent={'center'}
      sx={(theme) => ({
        borderTopLeftRadius: 4,
        borderBottomLeftRadius: 4,
        backgroundColor: theme.palette.grey[800],
        cursor: 'pointer',
      })}
    >
      <ChevronLeft sx={{ color: 'white', marginRight: 0.5 }} />
    </Stack>
  );
};

const NodeCard = styled(Stack, { shouldForwardProp: (prop) => prop !== 'primary' })<{ primary?: boolean }>(
  ({ theme, primary }) => ({
    width: '100%',
    borderWidth: 2,
    borderStyle: 'solid',
    borderColor: primary ? theme.palette.primary.main : theme.palette.grey[400],
    borderRadius: 4,
    zIndex: 10,
    minWidth: 0,
    backgroundColor: 'white',
    position: 'relative',
    transition: 'all 0.150s ease-in-out',
    '> .nodeCardFooter': {
      backgroundColor: primary ? theme.palette.primary.main : theme.palette.grey[400],
      color: primary ? 'white' : 'inherit',
      transition: 'all 0.150s ease-in-out',
    },
    '&:hover': {
      borderColor: primary ? theme.palette.primary.dark : theme.palette.primary.main,
      '> .nodeCardFooter': {
        backgroundColor: primary ? theme.palette.primary.dark : theme.palette.primary.main,
        color: 'white',
      },
    },
  })
);

const NodeCardContent = ({ onClick, children }: { onClick: () => void; children?: ReactNode[] }) => {
  return (
    <Stack
      spacing={0.75}
      flexGrow={1}
      padding={1.5}
      minWidth={0}
      onClick={(e) => {
        e.preventDefault();
        onClick();
      }}
      sx={{ cursor: 'pointer' }}
    >
      {children}
    </Stack>
  );
};

const NodeCardDetails = ({
  details,
  privacyStatus,
  factFindStatus,
  brokerAcknowledgementStatus,
  showPrivacyFactFindStatus,
}: {
  details?: string[];
  privacyStatus?: TypeOfEnablementEnumsIndividualDetailsStatus;
  factFindStatus?: TypeOfEnablementEnumsIndividualDetailsStatus;
  brokerAcknowledgementStatus?: TypeOfEnablementEnumsIndividualDetailsStatus;
  showPrivacyFactFindStatus?: boolean;
}) => {
  const getIconColorByStatus = (status: TypeOfEnablementEnumsIndividualDetailsStatus) => {
    switch (status) {
      case EnablementEnumsIndividualDetailsStatus.Active:
      case EnablementEnumsIndividualDetailsStatus.Signed:
        return 'success';
      case EnablementEnumsIndividualDetailsStatus.Sent:
        return 'info';
      case EnablementEnumsIndividualDetailsStatus.Disabled:
        return 'error';
      default:
        return 'warning';
    }
  };

  return (
    <Stack spacing={0.5} width={'100%'}>
      <Stack>
        {details?.map((detail, idx) => (
          <Typography key={idx} fontSize={10.5} color={'#4C4C4C'}>
            {detail}
          </Typography>
        ))}
      </Stack>
      {showPrivacyFactFindStatus && (
        <Stack spacing={0.5}>
          {privacyStatus && (
            <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
              <Stack direction={'row'} alignItems={'center'} spacing={1}>
                <IconButton
                  disableRipple
                  component={'div'}
                  sx={(theme) => ({
                    padding: '3px',
                    backgroundColor: theme.palette[getIconColorByStatus(privacyStatus)].lighter,
                  })}
                >
                  <PrivacyTipOutlined
                    sx={(theme) => ({ width: theme.spacing(1.5), height: theme.spacing(1.5) })}
                    color={getIconColorByStatus(privacyStatus)}
                  />
                </IconButton>
                <Typography fontSize={10} fontWeight={600} color={'textSecondary'}>
                  Privacy
                </Typography>
              </Stack>
              <Typography fontSize={10} variant={'small'}>
                {privacyStatus}
              </Typography>
            </Stack>
          )}
          {factFindStatus && (
            <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
              <Stack direction={'row'} alignItems={'center'} spacing={1}>
                <IconButton
                  disableRipple
                  component={'div'}
                  sx={(theme) => ({
                    padding: '3px',
                    backgroundColor: theme.palette[getIconColorByStatus(factFindStatus)].lighter,
                  })}
                >
                  <BallotOutlined
                    sx={(theme) => ({ width: theme.spacing(1.5), height: theme.spacing(1.5) })}
                    color={getIconColorByStatus(factFindStatus)}
                  />
                </IconButton>
                <Typography fontSize={10} fontWeight={600} color={'textSecondary'}>
                  Fact Find
                </Typography>
              </Stack>
              <Typography fontSize={10} variant={'small'}>
                {factFindStatus}
              </Typography>
            </Stack>
          )}
          {brokerAcknowledgementStatus && (
            <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
              <Stack direction={'row'} alignItems={'center'} spacing={1}>
                <IconButton
                  disableRipple
                  component={'div'}
                  sx={(theme) => ({
                    padding: '3px',
                    backgroundColor: theme.palette[getIconColorByStatus(brokerAcknowledgementStatus)].lighter,
                  })}
                >
                  <BallotOutlined
                    sx={(theme) => ({ width: theme.spacing(1.5), height: theme.spacing(1.5) })}
                    color={getIconColorByStatus(brokerAcknowledgementStatus)}
                  />
                </IconButton>
                <Typography fontSize={10} fontWeight={600} color={'textSecondary'}>
                  Broker Acknowledgement
                </Typography>
              </Stack>
              <Typography fontSize={10} variant={'small'}>
                {brokerAcknowledgementStatus}
              </Typography>
            </Stack>
          )}
        </Stack>
      )}
    </Stack>
  );
};

const NodeCardTitle = ({ children }: { children: string }) => {
  return (
    <Stack
      className="nodeCardFooter"
      flex={'row'}
      justifyContent={'center'}
      alignItems={'center'}
      paddingY={0.5}
      paddingX={0.5}
    >
      <Typography
        fontSize={10.5}
        fontWeight={700}
        noWrap
        width={'100%'}
        textAlign={'center'}
        sx={(theme) => ({ color: theme.palette.primary.contrastText })}
      >
        {children}
      </Typography>
    </Stack>
  );
};

export const EntityStructureNode = ({
  renderControl,
  renderTopHandle,
  renderBottomHandle,
  onClick,
  onClickBack,
  onClickDelete,
  fixedWidth = false,
  showBackButton = false,
  hideDeleteAction = false,
  roleTreeNode = false,
  data,
}: INode) => {
  const { nodeId, edgeId, title, titleSuffix, subtitles } = data;

  return (
    <Stack
      width={roleTreeNode || fixedWidth ? NODE_WIDTH : '100%'}
      minHeight={roleTreeNode ? NODE_HEIGHT : 0}
      data-testid={`node-${nodeId ? nodeId : 'consolidated-group'}`}
      direction={'row'}
    >
      {showBackButton && !roleTreeNode && <NodeBack onClick={onClickBack} />}

      <NodeCard primary={!edgeId}>
        {renderTopHandle}

        {titleSuffix && <NodeCardTitle>{titleSuffix}</NodeCardTitle>}

        <NodeCardContent
          onClick={() => {
            onClickBack?.();
            onClick?.();
          }}
        >
          <Typography variant="body2" noWrap>
            {title}
          </Typography>

          {titleSuffix && (
            <Stack direction={'row'} justifyContent={'space-between'} flexGrow={1}>
              <NodeCardDetails details={subtitles} />

              {!hideDeleteAction && (
                <IconButton
                  sx={{ alignSelf: 'flex-end' }}
                  size={'small'}
                  onClick={(e) => {
                    e.stopPropagation();
                    onClickDelete?.(data);
                  }}
                >
                  <DeleteOutline color={'error'} fontSize={'small'} />
                </IconButton>
              )}
            </Stack>
          )}
        </NodeCardContent>

        {renderBottomHandle}

        {renderControl}
      </NodeCard>
    </Stack>
  );
};
