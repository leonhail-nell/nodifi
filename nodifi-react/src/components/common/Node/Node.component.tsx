import { NodeData } from '@/types';
import { NodifiEnumKindsPerson } from '@/types/enums';
import { NODE_HEIGHT, NODE_WIDTH } from '@/utils';
import { ChevronLeft, DeleteOutline } from '@mui/icons-material';
import { IconButton, Stack, Typography } from '@mui/material';
import { styled } from '@mui/system';
import { ReactNode } from 'react';

type Node = {
  data: NodeData;
  onClickDelete?: (nodeId: string) => void;
  fixedWidth?: boolean;
  roleTreeNode?: boolean;
  primary?: boolean;
  showBackButton?: boolean;
  hideDeleteAction?: boolean;
  renderTopHandle?: ReactNode;
  renderBottomHandle?: ReactNode;
  renderControl?: false | ReactNode;
};

export const Node = ({
  renderControl,
  renderTopHandle,
  renderBottomHandle,
  onClickDelete,
  fixedWidth = false,
  showBackButton = false,
  primary = false,
  hideDeleteAction = false,
  roleTreeNode = false,
  data,
}: Node) => {
  const { entityName, kindId, kindName, partKindName } = data;

  const getNodeDetails = (data: NodeData) => {
    const { kindId, email, mobileNumber, abn, acn } = data;
    const details = [];

    if (kindId === NodifiEnumKindsPerson.Individual) {
      if (email) details.push(email);
      if (mobileNumber) details.push(mobileNumber);
    } else {
      if (abn) details.push(`ABN: ${abn}`);
      if (acn) details.push(`ACN: ${acn}`);
    }

    return details;
  };

  const isBusinessKind = kindId !== NodifiEnumKindsPerson.Individual;

  return (
    <Stack
      width={roleTreeNode || fixedWidth ? NODE_WIDTH : '100%'}
      minHeight={roleTreeNode ? NODE_HEIGHT : 0}
      direction={'row'}
    >
      {showBackButton && !roleTreeNode && <NodeBack />}

      <NodeCard primary={primary}>
        {renderTopHandle}

        <NodeCardContent>
          <Typography variant="body2" noWrap>
            {/* TODO: Remove default during integration */}
            {entityName || 'Entity Name'}
          </Typography>

          {isBusinessKind && (
            <Typography fontSize={10.5} fontWeight={600} color={'#4C4C4C'} noWrap>
              {kindName}
            </Typography>
          )}

          <Stack direction={'row'} justifyContent={'space-between'} flexGrow={1}>
            <NodeCardDetails details={getNodeDetails(data)} />

            {!hideDeleteAction && (
              <IconButton sx={{ alignSelf: 'flex-end' }} size={'small'} onClick={() => onClickDelete?.(data.nodeId)}>
                <DeleteOutline color={'error'} fontSize={'small'} />
              </IconButton>
            )}
          </Stack>
        </NodeCardContent>

        <NodeCardFooter>{partKindName}</NodeCardFooter>

        {renderBottomHandle}

        {renderControl}
      </NodeCard>
    </Stack>
  );
};

export const NodeBack = () => {
  return (
    <Stack
      position={'relative'}
      width={50}
      right={-4}
      padding={1}
      alignItems={'center'}
      justifyContent={'center'}
      sx={(theme) => ({ borderTopLeftRadius: 4, borderBottomLeftRadius: 4, backgroundColor: theme.palette.grey[800] })}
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

export const NodeCardContent = ({ children }: { children?: ReactNode[] }) => {
  return (
    <Stack spacing={0.75} flexGrow={1} padding={1.5}>
      {children}
    </Stack>
  );
};

export const NodeCardDetails = ({ details }: { details?: string[] }) => {
  return (
    <Stack>
      {details?.map((detail, idx) => (
        <Typography key={idx} fontSize={10.5} color={'#4C4C4C'}>
          {detail}
        </Typography>
      ))}
    </Stack>
  );
};

export const NodeCardFooter = ({ children }: { children: string }) => {
  return (
    <Stack className="nodeCardFooter" flex={'row'} justifyContent={'center'} alignItems={'center'} paddingY={0.5}>
      <Typography fontSize={10.5} fontWeight={700} color={'inherit'}>
        {children}
      </Typography>
    </Stack>
  );
};
