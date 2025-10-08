import CheckCircleOutlined from '@mui/icons-material/CheckCircleOutlined';
import Close from '@mui/icons-material/Close';
import DoNotDisturbAltOutlined from '@mui/icons-material/DoNotDisturbAltOutlined';
import QuestionMarkOutlined from '@mui/icons-material/QuestionMarkOutlined';
import { Box, BoxProps, Button, Card, Chip, Stack, Typography } from '@mui/material';
import { isNull } from '@nodifi/utils';
import { useCallback, useEffect, useRef, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { DataGroupItem } from './DataGroupItem.component';
export interface GroupItem {
  name: string;
  logo: string;
  quoteStatus?: boolean | null;
  items: {
    [key: string]: {
      label: string;
      summary: string;
    };
  };
}

export interface DataGroupProps {
  keys: string[];
  data: GroupItem[];
  filter: React.ComponentType<DataGroupFilterType>;
  isQuote?: boolean;
}

export interface DataGroupFilterType extends BoxProps {
  hiddenItems: GroupItem[];
  updatedCallback: (item: GroupItem) => void;
  showQuotedLenders?: (value: boolean) => void;
  groupData?: GroupItem[];
}

export const DataGroup = ({ keys, data, filter, isQuote = false }: DataGroupProps) => {
  const [groupData, setGroupData] = useState<GroupItem[]>(data || []);
  const [hiddenData, setHiddenData] = useState<GroupItem[]>([]);
  const [expandedItem, setExpandedItem] = useState('');
  const [expandedHeight, setExpandedHeight] = useState(0);
  const navigate = useNavigate();

  const DEFAULT_WIDTH = 350;

  const Filter = filter;

  const itemRefs = useRef<Record<string, HTMLDivElement[]>>({});

  const handleItemClicked = useCallback(
    (item: string) => {
      if (expandedItem === item) {
        setExpandedItem('');
        setExpandedHeight(0);
        return;
      }

      if (itemRefs.current[item]) {
        const currentItem = itemRefs.current[item];

        if (currentItem) {
          const tallest = currentItem
            .filter((item) => item)
            .reduce((accumulatedHeight, ref) => {
              return ref.scrollHeight > accumulatedHeight ? ref.scrollHeight : accumulatedHeight;
            }, 0);
          setExpandedHeight(tallest);
        }
      }

      setExpandedItem(item);
    },
    [expandedItem]
  );

  const handleHideData = useCallback(
    (item: GroupItem) => {
      const dataToHide = groupData.find((d) => d.name === item.name);

      if (!dataToHide) return;

      const updatedGroupData = groupData.filter((d) => d.name !== item.name);
      const updatedHiddenData = [...hiddenData, dataToHide];

      setGroupData(updatedGroupData);
      setHiddenData(updatedHiddenData);
    },
    [groupData, hiddenData]
  );

  const handleRestoreData = useCallback(
    (item: GroupItem) => {
      const dataToRestore = hiddenData.find((d) => d.name === item.name);

      if (!dataToRestore) return;

      const updatedGroupData = [...groupData, dataToRestore];
      const updatedHiddenData = hiddenData.filter((d) => d.name !== item.name);

      setGroupData(updatedGroupData.sort((a, b) => a.name.localeCompare(b.name)));
      setHiddenData(updatedHiddenData);
    },
    [hiddenData, groupData, setHiddenData, setGroupData]
  );

  const handleShowQuotedLenders = useCallback(
    (value: boolean) => {
      if (value) {
        return setGroupData(groupData.filter((item) => item.quoteStatus === value));
      }

      return setGroupData(data.filter((item) => !hiddenData.some((hidden) => hidden.name === item.name)));
    },
    [data, setGroupData, groupData, hiddenData]
  );

  useEffect(() => {
    setGroupData(data || []);
    setHiddenData([]);
  }, [data]);

  return (
    <Stack direction="column" sx={{ position: 'relative', width: '100%', height: '100%', overflow: 'auto' }}>
      <Stack direction="column" flexGrow={1} sx={{ position: 'absolute' }}>
        <Stack direction="row" spacing={2} useFlexGap>
          <Stack direction="column" flex={1} sx={{ position: 'sticky', left: 0, zIndex: 1, bgcolor: 'white' }}>
            <Box sx={{ width: DEFAULT_WIDTH, position: 'sticky', top: 0, bgcolor: 'white', zIndex: 1, py: 2 }}>
              <Filter
                hiddenItems={hiddenData as GroupItem[]}
                updatedCallback={(item: GroupItem) => handleRestoreData(item)}
                showQuotedLenders={handleShowQuotedLenders}
                groupData={groupData}
              />
            </Box>

            <Card
              variant="outlined"
              sx={(theme) => ({
                width: '350px',
                maxWidth: '350px',
                bgcolor: theme.palette.grey[100],
              })}
            >
              {keys.map((key) => (
                <DataGroupItem
                  key={key}
                  label={key}
                  expanded={expandedItem === key}
                  expandedHeight={expandedHeight}
                  onClick={() => handleItemClicked(key)}
                  refProp={(el: HTMLDivElement) => {
                    if (!itemRefs.current[key]) {
                      itemRefs.current[key] = [];
                    }

                    const currentItem = itemRefs.current[key];
                    if (currentItem) {
                      if (!currentItem.includes(el)) {
                        currentItem.push(el);
                      }
                    }
                  }}
                  showExpander
                />
              ))}
            </Card>
          </Stack>

          {groupData &&
            groupData.map((data) => (
              <Stack
                key={data.name}
                direction="column"
                flex={1}
                sx={{ zIndex: 0, bgcolor: 'white' }}
                className="lender-card"
              >
                <Box sx={{ bgcolor: 'white', pt: 2, position: 'sticky', top: 0 }}>
                  <Box sx={{ position: 'absolute', right: 0, top: 30 }}>
                    <Button
                      id="hide-resource"
                      variant="text"
                      disableRipple
                      disableElevation
                      size="small"
                      onClick={() => handleHideData(data)}
                      sx={{
                        '&:hover': {
                          bgcolor: 'transparent',
                        },
                        color: 'grey.600',
                      }}
                    >
                      <Close />
                    </Button>
                  </Box>
                  <Card
                    variant="outlined"
                    onClick={() => navigate(`/broker-hub/lender-resources/${data.name}`)}
                    sx={{
                      bgcolor: 'white',
                      zIndex: 1,
                      display: 'flex',
                      justifyContent: 'center',
                      alignItems: 'center',
                      cursor: 'pointer',
                      p: isQuote ? 2.2 : 3.6,
                      borderBottomLeftRadius: 0,
                      borderBottomRightRadius: 0,
                    }}
                    className={['lender-logo', data.logo].join(' ')}
                  >
                    <Stack spacing={1.5} alignItems={'center'} justifyContent={'center'}>
                      <Box
                        component={'img'}
                        src={data.logo}
                        alt={data.name}
                        sx={{ height: '40px', maxWidth: '225px' }}
                      />
                      {isQuote && (
                        <Stack direction={'row'} spacing={1} alignItems={'center'} justifyContent={'center'}>
                          <Typography variant={'caption'} color={'text.secondary'}>
                            Quote result
                          </Typography>
                          {isNull(data.quoteStatus) ? (
                            <Chip
                              size="small"
                              icon={<QuestionMarkOutlined color={'info'} />}
                              sx={(theme) => ({
                                backgroundColor: theme.palette.info.lighter,
                                color: theme.palette.info.main,
                              })}
                              label={'Unknown'}
                            />
                          ) : (
                            <Chip
                              size="small"
                              icon={
                                data?.quoteStatus ? (
                                  <CheckCircleOutlined color={'success'} />
                                ) : (
                                  <DoNotDisturbAltOutlined color={'warning'} />
                                )
                              }
                              sx={(theme) => ({
                                backgroundColor: data.quoteStatus
                                  ? theme.palette.success.lighter
                                  : theme.palette.warning.lighter,
                                color: data.quoteStatus ? theme.palette.success.main : theme.palette.warning.main,
                              })}
                              label={data.quoteStatus ? 'Quoted' : 'Not Quoted'}
                            />
                          )}
                        </Stack>
                      )}
                    </Stack>
                  </Card>
                </Box>
                <Card
                  variant="outlined"
                  sx={{
                    width: DEFAULT_WIDTH,
                    maxWidth: DEFAULT_WIDTH,
                    borderTop: 'none',
                    borderTopLeftRadius: 0,
                    borderTopRightRadius: 0,
                  }}
                >
                  {keys.map((key) => (
                    <DataGroupItem
                      key={key}
                      label={data.items[key]?.label}
                      summary={data.items[key]?.summary}
                      expanded={expandedItem === key}
                      expandedHeight={expandedHeight}
                      onClick={() => handleItemClicked(key)}
                      refProp={(el: HTMLDivElement) => {
                        if (!itemRefs.current[key]) {
                          itemRefs.current[key] = [];
                        }
                        const currentItem = itemRefs.current[key];

                        if (currentItem) {
                          if (!currentItem.includes(el)) {
                            currentItem.push(el);
                          }
                        }
                      }}
                    />
                  ))}
                </Card>
              </Stack>
            ))}
        </Stack>
      </Stack>
    </Stack>
  );
};
