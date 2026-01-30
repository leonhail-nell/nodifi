import { Box, List, Skeleton, Stack, Typography } from '@mui/material';
import { CrmEnumsEntityType, NodifiEnumKindsPart } from '@nodifi/types';
import { useCallback } from 'react';
import { useNavigate } from 'react-router-dom';
import { EntityStructureListViewVariant } from '../../constants';

import { individuals as individualsPaths } from '@nodifi/paths/shared/individuals.paths';
import { organisations as organisationsPaths } from '@nodifi/paths/shared/organisations.paths';
import { EntityStructureListNode } from '../Organisations/EntityStructure/EntityStructureListNode.component';

interface RelationshipsListViewProps {
  data: App.Crm.Data.Responses.TreeData[];
  noDataLabel?: string;
  isLoading?: boolean;
  handleNodeDelete?: (node: App.Crm.Data.Responses.TreeData, parentNode?: App.Crm.Data.Responses.TreeData) => void;
}

export const RelationshipsListView = ({
  data,
  isLoading = false,
  noDataLabel = 'No data available.',
  handleNodeDelete,
}: RelationshipsListViewProps) => {
  const navigate = useNavigate();

  const renderTreeNodes = useCallback(
    (nodes: App.Crm.Data.Responses.TreeData[], depth = 0): React.ReactElement[] => {
      return nodes.map((node, index) => (
        <EntityStructureListNode
          key={node.edgeId || node.nodeId}
          node={node}
          depth={depth}
          variant={EntityStructureListViewVariant.Relationship}
          hasSiblings={nodes.length > 1 && index < nodes.length - 1}
          handleNodeClick={() =>
            navigate(
              node.entityType === CrmEnumsEntityType.Organisation
                ? organisationsPaths.organisations.organisation.home.href(node.nodeId)
                : individualsPaths.individuals.individual.home.href(node.nodeId)
            )
          }
          handleOnDeleteNode={() =>
            handleNodeDelete?.(
              node,
              // For key individuals, we need the direct ancestor node as they hold the relevant edgeId
              // [relationships at present only support a depth of 1]
              depth > 0 && !!data[0].edgeId ? data[0] : undefined
            )
          }
          renderChildren={(children) => renderTreeNodes(children, depth + 1)}
          isReadOnly={false}
          disableRemove={node.edgeKind === NodifiEnumKindsPart.KeyContact}
        />
      ));
    },
    [data, handleNodeDelete, navigate]
  );

  if (isLoading) {
    return (
      <Box
        sx={{
          border: '1px solid',
          borderColor: 'divider',
          borderRadius: 1,
          padding: 1,
        }}
      >
        <Stack direction={'row'} alignItems={'center'} spacing={1}>
          <Skeleton variant={'rounded'} width={40} height={40} />
          <Stack spacing={0.5} flex={1}>
            <Skeleton variant={'text'} width={'60%'} height={20} />
            <Skeleton variant={'text'} width={'40%'} height={16} />
          </Stack>
          <Stack direction={'column'} spacing={0.25}>
            <Skeleton variant={'circular'} width={4} height={4} />
            <Skeleton variant={'circular'} width={4} height={4} />
            <Skeleton variant={'circular'} width={4} height={4} />
          </Stack>
        </Stack>
      </Box>
    );
  }

  if (data.length === 0) {
    return <Typography color={'text.secondary'}>{noDataLabel}</Typography>;
  }

  return <List disablePadding>{renderTreeNodes(data)}</List>;
};
