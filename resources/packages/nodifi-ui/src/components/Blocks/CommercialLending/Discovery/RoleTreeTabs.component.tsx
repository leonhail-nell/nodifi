import Add from '@mui/icons-material/Add';
import TabList from '@mui/lab/TabList';
import { Button, Stack, Tab } from '@mui/material';
import { NodifiEnumKindsPart } from '@nodifi/types';
import { truncate } from 'lodash';
import { Link } from 'react-router-dom';
import 'reactflow/dist/style.css';
import { ConsolidatedGroupTab } from '../../../../constants';

export interface RoleTreeTabsProps {
  structures?: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
}

export const RoleTreeTabs = ({ structures }: RoleTreeTabsProps) => {
  const hasConsolidatedGroup = structures && structures.length > 1;

  const tabLabel = (node: App.ApplicationForms.RoleTree.Data.Responses.NodeData, index?: number) => {
    if (node.kind.id === NodifiEnumKindsPart.Applicant) {
      return 'Primary Entity';
    }

    const entityName = node.entity.name ? node.entity.name : `Unrelated Entity ${index}`;

    return node.meta.purpose ? `${truncate(node.meta.purpose)} - ${entityName}` : entityName;
  };

  return (
    <Stack direction={'row'} justifyContent={'space-between'} sx={{ borderBottom: 1, borderColor: 'divider' }}>
      <TabList>
        {hasConsolidatedGroup && (
          <Tab label="Consolidated Group" component={Link} to={'./consolidated-group'} value={ConsolidatedGroupTab} />
        )}
        {structures?.map((structure, index) => (
          <Tab
            id={`${structure.entity.name}-${index}`}
            key={index}
            component={Link}
            to={`./${structure.id}`}
            label={tabLabel(structure, index)}
            value={structure.id}
          />
        ))}
      </TabList>

      <Link
        to={`../spv/create`}
        relative="path"
        state={
          {
            partKind: { name: 'Special Purpose Vehicle', id: NodifiEnumKindsPart.SpecialPurposeVehicle },
          } satisfies { partKind: App.Data.KindData }
        }
      >
        <Button variant={'text'} startIcon={<Add />}>
          SPV
        </Button>
      </Link>
    </Stack>
  );
};
