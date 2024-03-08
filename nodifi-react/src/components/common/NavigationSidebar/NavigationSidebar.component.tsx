import { NavBarNode, NavigationItem, TypeOfLoanTypeWithCommercial } from '@/components';
import { ApplicationListItems, NodeListItems } from '@/constants';
import { Button, List, Stack, Typography } from '@mui/material';
import { NavLink } from 'react-router-dom';

export interface NavigationSidebarProps {
  application?: App.Data.Applications.ApplicationData & {
    type: TypeOfLoanTypeWithCommercial;
  };
  node?: App.Data.Applications.PersonData & App.Data.Applications.BusinessData;
}

export const NavigationSidebar = ({ application, node }: NavigationSidebarProps) => {
  const ApplicationList = () => {
    if (!application) return null;

    return (
      <List>
        {ApplicationListItems[application.type]?.map((item, index) => (
          <NavLink key={index} to={item.route}>
            {({ isActive }) => <NavigationItem title={item.title} icon={item.icon} isActive={isActive} />}
          </NavLink>
        ))}
      </List>
    );
  };

  const NodeList = () => {
    if (!application || !node || !NodeListItems[application.type]) return null;

    return (
      <List>
        {NodeListItems[application?.type]?.[node.parentPartKind?.id as App.Data.KindData['id']]?.map((item, index) => (
          <NavLink key={index} to={item.route}>
            {({ isActive }) => <NavigationItem title={item.title} icon={item.icon} isActive={isActive} />}
          </NavLink>
        ))}
      </List>
    );
  };

  return (
    <Stack
      direction="column"
      spacing={2}
      sx={(theme) => ({
        paddingX: theme.spacing(2),
        paddingY: theme.spacing(3),
        width: theme.spacing(32),
        backgroundColor: theme.palette.grey[100],
      })}
    >
      <Typography variant="h3">Application</Typography>

      {node && (
        <NavBarNode
          title={node.fullname || node.registeredBusinessName}
          data={{
            kindId: node.kind?.id || '',
            kindName: node.kind?.name || '',
            partKindId: node.parentPartKind?.id || '',
            partKindName: node.parentPartKind?.name || '',
            nodeId: node.id,
          }}
          minHeight={0}
          abn={node.abnNumber}
          acn={node.acnNumber}
          email={node.email}
          kind={node.kind || undefined}
          partKind={node.parentPartKind || undefined}
        />
      )}

      <Stack spacing={0.25}>
        <Typography variant="body2">{application?.name}</Typography>
        <Typography>{application?.type}</Typography>
      </Stack>

      <Stack sx={{ flexGrow: 1, overflow: 'auto' }}>{node ? <NodeList /> : <ApplicationList />}</Stack>

      <Stack>
        <Button
          variant="contained"
          disableRipple
          disableElevation
          sx={(theme) => ({
            color: theme.palette.text.primary,
            backgroundColor: theme.palette.grey[200],
            '&:hover': {
              backgroundColor: theme.palette.grey[300],
            },
          })}
        >
          <Typography variant="body2">Save & Exit</Typography>
        </Button>
      </Stack>
    </Stack>
  );
};
