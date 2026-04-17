<?php

namespace App\Http\Controllers;

use App\User;
use App\Message;
use App\Chat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\NotificationController;

class MessageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function inbox()
    {
        $user = Auth::user();
        
        $messages = Message::where('chats.user_id',  $user->id)
                ->orWhere('chats.sender_id', $user->id)
                ->join('chats', 'messages.chat_id', '=', 'chats.id')
                ->groupBy('chat_id')
                ->orderBy('messages.sended_at', 'DESC')
                ->get();
        
        return view('messages.inbox', compact('user', 'messages'));
    }

    public function compose($userIdTo)
    {
        $user = User::findOrFail($userIdTo);
        
        $chat = $this->checkChat($userIdTo, Auth::user()->id);
        
        return view('messages.compose', compact('user', 'chat'));
    }
    
    private function checkChat($user_id, $sender_id) 
    {
        $chat = Chat::where('user_id',  $user_id)
                ->where('sender_id', $sender_id)
                ->get();
        
        if(!empty($chat[0]->id)){
           return $chat[0]->id;
        } else {
            $chat = Chat::where('sender_id',  $user_id)
                ->where('user_id', $sender_id)
                ->get();
            if(!empty($chat[0]->id)){
                return $chat[0]->id;
            } else {
                $chat = new Chat();
                $chat->user_id = $user_id;
                $chat->sender_id = $sender_id;
                $chat->save();
                return $chat->id;
            }
        }
        
        return null;
        
    }
    
    public function reply($id)
    {
        $message = Message::findOrFail($id);

        return view('messages.reply', compact('message'));
    }
    
    public function detailsMessage($id) 
    {
        $id = $id;
        $user = Auth::user();
        
        $messages = Message::select('messages.*')
                ->where('chats.id',  $id)
                ->join('chats', 'messages.chat_id', '=', 'chats.id')
                ->orderBy('messages.sended_at', 'ASC')
                ->get();
                
        if(empty($messages->count())){
            return redirect()->away('/login');
        }
       
        $lastMessage = Message::where("chat_id", $id)
                        ->orderBy('sended_at', 'DESC')
                        ->limit(1)
                        ->get();
        
        foreach ($lastMessage as $last){
          //  echo '<pre>';var_dump($last->sender_id != $user->id);die;
            if($last->sender_id != $user->id){
               DB::update("UPDATE messages SET isreaded = 1 WHERE chat_id = " .$id);
            }
        }
        
        return view('messages.details', compact('user', 'messages', 'id'));
    }
    
    public function answerdetails(Request $request) 
    {        
    
        try {
            $user = Auth::user();
            $this->validatePost($request);

            $message = new Message();
            $message->text = $request->text;
            $message->user_id = $request->userId;
            $message->sender_id = $user->id;
            $message->chat_id = $request->messageId;
            $message->message_id = null;
            $message->sended_at = DB::raw('now()');

            $message->save();

            $notify = User::where('id', $request->userId)->select('expo_id')->first();
            $expo_id = $notify->expo_id;

            (new NotificationController)->send($expo_id, 'Footbowl', Auth::user()->name . ': ' . $request->text);

            $type = 'success';
            $msg = 'Resposta enviada com sucesso!';
        } catch (\Exception $exc) {
            $msg = 'Não foi possível deixar a mensagem, tente novamente.<br>' . $exc->getMessage();
            $type = 'danger';
        } finally {
            
            $id = $request->messageId;
            
            $messages = Message::select('messages.*')
                ->where('chats.id',  $id)
                ->join('chats', 'messages.chat_id', '=', 'chats.id')
                ->orderBy('messages.sended_at', 'ASC')
                ->get();
            
            return view('messages.details', compact('type', 'msg',  'user', 'messages','id'));
        }
    }

    public function answer(Request $request)
    {
        try {
            $user = Auth::user();
            $this->validatePost($request);

            $message = new Message();
            $message->text = $request->text;
            $message->user_id = $request->userId;
            $message->sender_id = $user->id;
            $message->message_id = $request->messageId;
            $message->sended_at = DB::raw('now()');

            $message->save();

            $notify = User::where('id', $request->userId)->select('expo_id')->first();
            $expo_id = $notify->expo_id;

            (new NotificationController)->send($expo_id, 'Footbowl', Auth::user()->name . ': ' . $request->text);

            $type = 'success';
            $msg = 'Resposta enviada com sucesso!';
        } catch (\Exception $exc) {
            $msg = 'Não foi possível deixar a mensagem, tente novamente.<br>' . $exc->getMessage();
            $type = 'danger';
        } finally {
            $message = Message::findOrFail($request->messageId);

            return view('messages.reply', compact('type', 'msg', 'message'));
        }
    }

    public function read($id)
    {
        $message = Message::findOrFail($id);
        $user = Auth::user();

        if ($user->id == $message->user_id && $message->isreaded == 0) {
            $message->isreaded = 1;
            $message->save();
        }

        return view('messages.read', compact('message'));
    }

    public function new(Request $request)
    {
        try {
            $userTo = User::findOrFail($request->userId);
            
            $userFrom = Auth::user();
            $this->validatePost($request);
       
            $messagesId = $this->getMessageId($userTo->id, $userFrom->id);
            
            $message = new Message();
            $message->text = $request->text;
            $message->user_id = $userTo->id;
            $message->sender_id = $userFrom->id;
            $message->message_id = $messagesId;
            $message->chat_id = $request->chatId;
            $message->sended_at = DB::raw('now()');
            
            $message->save();

            $expo_id = $userTo->expo_id;

            (new NotificationController)->send($expo_id, 'Footbowl', Auth::user()->name . ': ' . $request->text);
           
            $type = 'success';
            $msg = 'Mensagem enviada com sucesso!';
        } catch (\Exception $exc) {
            $msg = 'Não foi possível deixar a mensagem, tente novamente.<br>' . $exc->getMessage();
            $type = 'danger';
        } finally {
            $user = $userTo;
            $chat = $request->chatId;
            return redirect()->away('/mensagens/details/'.$request->chatId);
        }
    }
    
    private function getMessageId(int $user, int $from): ?int
    {
        $messages = Message::where('user_id',  $user)
                ->where('sender_id',$from)
                ->orderBy('id', 'ASC')
                ->limit(1)
                ->get();
        if(!empty($messages[0]->id)){
            return $messages[0]->id;
        }
        return null;
    }

    private function validatePost(Request $request)
    {
        $rules = [
            'text' => 'required',
            'userId' => 'required'
        ];
        $messages = [
            'text.required' => 'O texto da mensagem é obrigatório.',
            'userId.required' => 'Informe corretamente o destinatário da mensagem.'
        ];

        return $request->validate($rules, $messages);
    }

}
