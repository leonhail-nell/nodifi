import { DeleteDialog, NodeControl } from '@/components';
import { NodeData } from '@/types';
import { NodifiEnumKindsBusiness, NodifiEnumKindsPerson, TypeOfNodifiEnumKindsBusiness } from '@/types/enums';
import { DeleteOutline } from '@mui/icons-material';
import { IconButton, Stack, Typography, styled } from '@mui/material';
import { useState } from 'react';
import { Handle, NodeProps, Position } from 'reactflow';

export type RoleTreeNodeType = {
  type: Exclude<TypeOfNodifiEnumKindsBusiness, '5-1'>;
  partKind?: string;
};

const RoleTreeNodeCard = styled(Stack, { shouldForwardProp: (prop) => prop !== 'primary' })<{ primary?: boolean }>(
  ({ theme, primary }) => ({
    width: 260,
    minHeight: 105,
    position: 'relative',
    borderLeft: 'solid',
    borderRight: 'solid',
    borderTop: 'solid',
    borderLeftWidth: '2px',
    borderRightWidth: 2,
    borderTopWidth: 2,
    borderTopColor: primary ? theme.palette.primary.main : theme.palette.grey[400],
    borderLeftColor: primary ? theme.palette.primary.main : theme.palette.grey[400],
    borderRightColor: primary ? theme.palette.primary.main : theme.palette.grey[400],
    borderTopLeftRadius: '4px',
    borderTopRightRadius: '4px',
    bgcolor: 'white',
    transition: 'all 0.150s ease-in-out',
    '&:hover': {
      borderColor: primary ? theme.palette.primary.dark : theme.palette.primary.main,
      '+ .partKind': {
        backgroundColor: primary ? theme.palette.primary.dark : theme.palette.primary.main,
      },
    },
  })
);

export const RoleTreeNodeCardDetails = ({ details }: { details?: string[] }) => {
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

export const RoleTreeNode = (props: NodeProps<NodeData>) => {
  const { data } = props;
  const [open, setOpen] = useState(false);

  const isBusiness = data.kindId !== NodifiEnumKindsPerson.Individual;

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

  return (
    <>
      <DeleteDialog
        onDelete={() => console.log('delete')}
        onClose={() => setOpen(false)}
        onCancel={() => setOpen(false)}
        open={open}
        title={'Delete Node?'}
      >
        <Stack spacing={2}>
          <Typography>
            Are you sure you want to delete $entityName from the structure? Any child nodes will also be unlinked from
            the tree.
          </Typography>

          <Typography>
            This action cannot be undone, however the entity details are not deleted and can be re-added under the
            select existing option when adding an entity.
          </Typography>
        </Stack>
      </DeleteDialog>

      <RoleTreeNodeCard primary={data.primaryBorrower}>
        <Handle
          type="target"
          position={Position.Top}
          isConnectable={false}
          style={{ background: 'none', border: 'none' }}
        />

        <Stack padding={1.5} spacing={0.75} flexGrow={1}>
          <Typography variant="body2" noWrap>
            Entity Name
          </Typography>

          {isBusiness && (
            <Typography fontSize={10.5} fontWeight={600} color={'#4C4C4C'}>
              {data.kindName}
            </Typography>
          )}

          <Stack direction={'row'} justifyContent={'space-between'} flexGrow={1}>
            <RoleTreeNodeCardDetails details={getNodeDetails(data)} />

            {!data.primaryBorrower && (
              <IconButton sx={{ alignSelf: 'flex-end' }} size={'small'} onClick={() => setOpen(true)}>
                <DeleteOutline color={'error'} fontSize={'small'} />
              </IconButton>
            )}
          </Stack>
        </Stack>
      </RoleTreeNodeCard>

      <Stack
        className={'partKind'}
        sx={(theme) => ({
          alignItems: 'center',
          paddingY: 0.5,
          backgroundColor: data.primaryBorrower ? theme.palette.primary.main : theme.palette.grey[400],
          borderBottomLeftRadius: '4px',
          borderBottomRightRadius: '4px',
          transition: 'all 0.150s ease-in-out',
        })}
      >
        <Typography
          className={'partKindName'}
          fontSize={10.5}
          fontWeight={700}
          color={data.primaryBorrower ? 'white' : 'inherit'}
        >
          {data.partKindName}
        </Typography>
      </Stack>

      <Handle
        type="source"
        position={Position.Bottom}
        id="node-handle"
        isConnectable={false}
        style={{ background: 'none', border: 'none' }}
      />

      {(data.kindId === NodifiEnumKindsBusiness.Trust ||
        data.kindId === NodifiEnumKindsBusiness.Company ||
        data.kindId === NodifiEnumKindsBusiness.Partnership) && (
        <NodeControl
          nodeId={data.nodeId}
          type={data.kindId}
          sx={{
            position: 'absolute',
            left: '50%',
            transform: 'translateX(-50%)',
            bottom: -46,
          }}
        />
      )}
    </>
  );
};
