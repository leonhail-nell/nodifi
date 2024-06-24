import { Extension, getAttributes } from '@tiptap/core';
import { Plugin, PluginKey } from '@tiptap/pm/state';

declare module '@tiptap/core' {
  interface Commands<ReturnType> {
    linkMenu: {
      openLinkMenu: () => ReturnType;
      closeLinkMenu: () => ReturnType;
    };
  }
}

export enum LinkMenuState {
  hidden,
  visible,
}

export type LinkMenuHandlerStorage = {
  state: LinkMenuState;
};

export const LinkMenuHandler = Extension.create<undefined, LinkMenuHandlerStorage>({
  name: 'linkMenuHandler',
  addStorage() {
    return {
      state: LinkMenuState.hidden,
    };
  },
  addCommands() {
    return {
      openLinkMenu:
        () =>
        ({ editor, chain, dispatch }) => {
          const currentMenuState = this.storage.state;
          if (editor.isActive('link')) {
            if (currentMenuState !== LinkMenuState.visible) {
              chain().extendMarkRange('link').focus().run();
            }
          }
          if (dispatch) {
            this.storage.state = LinkMenuState.visible;
          }
          return true;
        },
      closeLinkMenu:
        () =>
        ({ commands, dispatch }) => {
          const currentMenuState = this.storage.state;
          if (currentMenuState === LinkMenuState.hidden) {
            return false;
          }
          commands.focus();
          if (dispatch) {
            this.storage.state = LinkMenuState.hidden;
          }
          return true;
        },
    };
  },
  addKeyboardShortcuts() {
    return {
      'Mod-Shift-u': () => {
        this.editor.commands.openLinkMenu();
        return true;
      },
    };
  },
  addProseMirrorPlugins() {
    return [
      new Plugin({
        key: new PluginKey('handleClickLinkForMenu'),
        props: {
          handleClick: (view, _, event) => {
            const attrs = getAttributes(view.state, 'link');
            const link = (event.target as HTMLElement).closest('a');
            if (link && attrs.href && this.storage.state === LinkMenuState.hidden) {
              this.editor.commands.openLinkMenu();
            } else {
              this.editor.commands.closeLinkMenu();
            }
            return false;
          },
        },
      }),
    ];
  },
});
