import React, { useState } from 'react';
import { formatDistanceToNow } from 'date-fns';
import { zhCN } from 'date-fns/locale';
import { Trash2 } from 'lucide-react';
import { useAuth } from '../contexts/AuthContext';
import { Card, CardHeader, CardContent } from './ui/card';
import { Button } from './ui/button';
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from './ui/dialog';

interface Message {
  id: number;
  content: string;
  username: string;
  user_id: number;
  created_at: string;
}

interface MessageCardProps {
  message: Message;
  onDelete: (id: number) => void;
}

const MessageCard: React.FC<MessageCardProps> = ({ message, onDelete }) => {
  const { user } = useAuth();
  const isOwner = user?.id === message.user_id;
  const [showDeleteDialog, setShowDeleteDialog] = useState(false);

  const handleDelete = () => {
    onDelete(message.id);
    setShowDeleteDialog(false);
  };

  return (
    <>
      <Card className="bg-white/80 backdrop-blur-sm hover:shadow-xl transition-all duration-300 border-0 shadow-lg rounded-2xl overflow-hidden group">
        <div className="bg-gradient-to-r from-blue-500/5 via-indigo-500/5 to-purple-500/5 p-1">
          <CardHeader className="flex flex-row items-start justify-between space-y-0 pb-3 bg-white/50">
            <div className="flex flex-col space-y-1">
              <div className="flex items-center space-x-2">
                <div className="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center text-white font-semibold text-sm shadow-md">
                  {message.username.charAt(0).toUpperCase()}
                </div>
                <span className="font-semibold text-base text-slate-900">{message.username}</span>
              </div>
              <span className="text-xs text-slate-500 ml-10">
                {formatDistanceToNow(new Date(message.created_at), { addSuffix: true, locale: zhCN })}
              </span>
            </div>
            {isOwner && (
              <Button 
                variant="ghost" 
                size="icon" 
                className="h-9 w-9 text-slate-400 hover:text-red-500 hover:bg-red-50/80 rounded-xl transition-all opacity-0 group-hover:opacity-100" 
                onClick={() => setShowDeleteDialog(true)}
              >
                <Trash2 size={18} />
              </Button>
            )}
          </CardHeader>
          <CardContent className="bg-white/50 pt-0 pb-4">
            <p className="text-sm text-slate-700 whitespace-pre-wrap leading-relaxed pl-10 break-words overflow-hidden">
              {message.content}
            </p>
          </CardContent>
        </div>
      </Card>

      <Dialog open={showDeleteDialog} onOpenChange={setShowDeleteDialog}>
        <DialogContent>
          <DialogHeader>
            <DialogTitle>确认删除</DialogTitle>
            <DialogDescription>
              确定要删除这条留言吗？此操作无法撤销。
            </DialogDescription>
          </DialogHeader>
          <DialogFooter>
            <Button variant="outline" onClick={() => setShowDeleteDialog(false)}>
              取消
            </Button>
            <Button variant="destructive" onClick={handleDelete}>
              确认删除
            </Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>
    </>
  );
};

export default MessageCard;
