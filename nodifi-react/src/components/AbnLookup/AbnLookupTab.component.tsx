import { TooltipWrapper } from '@/components';
import { tabItems } from '@/constants';
import { TabValue } from '@/types';
import { parseAbnCurrentResult, parseAbnHistoricalResult } from '@/utils';
import ContentCopyIcon from '@mui/icons-material/ContentCopy';
import { Box, Divider, List, ListItem, ListItemButton, ListItemText, Tab, Tabs } from '@mui/material';
import { isEmpty } from 'lodash';
import { ReactElement, useCallback, useEffect, useState } from 'react';
import { AbnLookupTabProps } from './AbnLookupTab.types';

export const AbnLookupTab = ({ businessEntity }: AbnLookupTabProps): ReactElement => {
  const [tab, setTab] = useState<number>(0);
  const [tabData, setTabData] = useState<TabValue>({ current: undefined, historical: undefined });

  useEffect(() => {
    if (businessEntity && businessEntity.length) {
      for (const entity of businessEntity) {
        setTabData({
          current: parseAbnCurrentResult(entity),
          historical: parseAbnHistoricalResult(entity),
        });
      }
    }
  }, [businessEntity]);

  const handleCopyTab = useCallback((type: keyof TabValue, id?: string) => {
    if (id) {
      const htmlContent = document.getElementById(id);

      if (htmlContent) {
        htmlContent.getRootNode;
        const range = document.createRange();
        range.selectNode(htmlContent);

        const textarea = document.createElement('textarea');
        textarea.value = range.toString();
        textarea.style.position = 'absolute';
        textarea.style.left = '-9999px';
        document.body.appendChild(textarea);

        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
        window.getSelection()?.removeAllRanges();
      }
    }

    setTabData((prevTabData) => {
      const newtabData = { ...prevTabData };
      newtabData[type]?.forEach((t) => {
        if (id === t.isCopied.id) {
          t.isCopied.value = true;
        }
      });
      return newtabData;
    });
  }, []);

  const handleCloseTooltip = useCallback((type: keyof TabValue, id?: string) => {
    setTabData((prevTabData) => {
      const newtabData = { ...prevTabData };
      newtabData[type]?.forEach((t) => {
        if (id === t.isCopied.id) {
          t.isCopied.value = false;
        }
      });
      return newtabData;
    });
  }, []);

  const tabListSecondary = (value: string): ReactElement => {
    const splitValue = value.split('|');

    return (
      <span>
        {splitValue &&
          splitValue.map((v, i) => (
            <span key={i}>
              <span>{v}</span>
              <br />
            </span>
          ))}
      </span>
    );
  };
  return (
    <Box id="AbnSearchTab">
      <Box sx={{ width: '100%' }}>
        <Box sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <Tabs value={tab} onChange={(_, value) => setTab(value)} aria-label="basic tabs">
            {tabItems.map((tab) => (
              <Tab
                label={tab.value}
                key={tab.id}
                id={`simple-tabpanel-${tab.id}`}
                aria-controls={`simple-tab-${tab.id}`}
                sx={{ textTransform: 'none', fontSize: '14px', fontWeight: '700' }}
              />
            ))}
          </Tabs>
        </Box>
        {Object.keys(tabData).map((key, index) => (
          <div
            key={index}
            role="tabpanel"
            hidden={tab !== index}
            id={`simple-tabpanel-${index}`}
            aria-labelledby={`simple-tab-${index}`}
          >
            {tab !== index}
            {tab === index && (
              <Box sx={{ height: 700, overflow: 'auto' }}>
                <List dense sx={{ width: '100%', p: '0px' }}>
                  {tabData[key as keyof TabValue] &&
                    tabData[key as keyof TabValue]?.map(
                      (tabs, index) =>
                        !isEmpty(tabs.value) && (
                          <Box key={index}>
                            <TooltipWrapper
                              open={tabs.isCopied.value}
                              arrow
                              title="Copied to Clipboard!"
                              handleTooltipClose={() => handleCloseTooltip(key as keyof TabValue, tabs.isCopied.id)}
                              placement="top"
                            >
                              <ListItem
                                secondaryAction={
                                  <ContentCopyIcon
                                    fontSize="small"
                                    sx={(theme) => ({ color: theme.palette.text.secondary })}
                                  />
                                }
                                onClick={() => handleCopyTab(key as keyof TabValue, tabs.isCopied.id)}
                                disablePadding
                              >
                                <ListItemButton>
                                  <ListItemText
                                    id={tabs.isCopied.id}
                                    primary={tabs.text}
                                    secondary={tabListSecondary(tabs.value)}
                                    sx={(theme) => ({
                                      '.MuiListItemText-primary': {
                                        fontSize: '14px',
                                        fontWeight: 400,
                                        color: theme.palette.text.secondary,
                                      },
                                      '.MuiListItemText-secondary': {
                                        fontSize: '14px',
                                        fontWeight: 600,
                                        color: theme.palette.text.primary,
                                      },
                                    })}
                                  />
                                </ListItemButton>
                              </ListItem>
                            </TooltipWrapper>
                            <Divider />
                          </Box>
                        )
                    )}
                </List>
              </Box>
            )}
          </div>
        ))}
      </Box>
      <Box></Box>
    </Box>
  );
};
